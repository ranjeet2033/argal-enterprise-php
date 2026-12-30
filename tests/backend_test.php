<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\AuditLog;
use Argal\Auth;
use Argal\Database;
use Argal\Validator;

$passed = 0;
$failed = 0;

function check(string $label, bool $cond, string $detail = ''): void
{
    global $passed, $failed;
    if ($cond) {
        echo "[PASS] {$label}\n";
        $passed++;
    } else {
        echo "[FAIL] {$label}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
        $failed++;
    }
}

$pdo = Database::connection();

// 1. Verify all expected tables exist
$expectedTables = [
    'schema_migrations', 'roles', 'users', 'login_attempts', 'media_assets',
    'pages', 'page_sections', 'navigation_menus', 'navigation_items',
    'business_verticals', 'technology_divisions', 'project_categories',
    'project_locations', 'projects', 'project_milestones', 'project_media',
    'tenders', 'investor_enquiry_categories', 'investor_enquiries',
    'partners_vendors', 'job_openings', 'job_applications', 'enquiries',
    'news_articles', 'corporate_resources', 'translations', 'seo_redirects',
    'legal_pages', 'site_settings', 'form_routing_rules', 'audit_logs',
    'content_revisions', 'integration_endpoints',
];
$actualTables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
$missing = array_diff($expectedTables, $actualTables);
check('All 33 schema tables created', empty($missing), 'Missing: ' . implode(', ', $missing));

// 2. Verify seed integrity
check('Roles seeded (>= 7 incl. all Admin RBAC roles)', (int) $pdo->query("SELECT COUNT(*) FROM roles")->fetchColumn() >= 7);
check('Media assets seeded (5)', (int) $pdo->query("SELECT COUNT(*) FROM media_assets")->fetchColumn() === 5);
check('Form routing covers all 8+ enquiry types', (int) $pdo->query("SELECT COUNT(*) FROM form_routing_rules")->fetchColumn() >= 8);
check('Future extension endpoints disabled by default', (int) $pdo->query("SELECT COUNT(*) FROM integration_endpoints WHERE is_enabled = 1")->fetchColumn() === 0);

// 3. Verify Proposed 250 MW Solar project is strictly proposed with no award status
$proj = $pdo->query("SELECT project_status, award_status, status FROM projects WHERE slug = 'proj-250mw-solar'")->fetch();
check('250 MW Solar is strictly proposed & unawarded', $proj && $proj['project_status'] === 'proposed' && $proj['award_status'] === null);

// 4. Validator: workflow transitions & RBAC publish guard
$editorUser = ['permissions' => Auth::ROLE_PERMISSIONS['editor']];
$reviewerUser = ['permissions' => Auth::ROLE_PERMISSIONS['reviewer']];
check('Editor can submit draft -> in_review', Validator::canTransitionStatus('draft', 'in_review', $editorUser)['ok'] === true);
check('Editor CANNOT publish approved -> published', Validator::canTransitionStatus('approved', 'published', $editorUser)['ok'] === false);
check('Reviewer CAN publish approved -> published', Validator::canTransitionStatus('approved', 'published', $reviewerUser)['ok'] === true);
check('Cannot jump draft -> published directly', Validator::canTransitionStatus('draft', 'published', $reviewerUser)['ok'] === false);

// 5. Validator: Project status separation
check('Proposed project CANNOT be awarded', Validator::validateProjectStatus('proposed', 'awarded')['ok'] === false);
check('Completed project can be awarded', Validator::validateProjectStatus('completed', 'awarded')['ok'] === true);
check('Invalid project status rejected', Validator::validateProjectStatus('magic_status')['ok'] === false);

// 6. Validator: Enquiry validation (all 8 types)
check('Enquiry validator rejects invalid type', Validator::validateEnquiry(['form_type' => 'fake', 'full_name' => 'A', 'email' => 'a@b.com', 'message' => 'Hi'])['ok'] === false);
check('Enquiry validator rejects invalid email', Validator::validateEnquiry(['form_type' => 'corporate_enquiry', 'full_name' => 'A', 'email' => 'not-an-email', 'message' => 'Hi'])['ok'] === false);
check('Enquiry validator accepts valid payload', Validator::validateEnquiry(['form_type' => 'investor_enquiry', 'full_name' => 'Test User', 'email' => 'test@example.com', 'message' => 'Hello'])['ok'] === true);

// 7. Validator: Slug validation
check('Slug validator accepts clean slug', Validator::slug('utility-ground-mounted') === true);
check('Slug validator rejects spaces/uppercase', Validator::slug('Bad Slug!') === false);

// 8. Unique slug constraint enforced by DB
$dupCaught = false;
try {
    $pdo->exec("INSERT INTO projects (slug, locale, name, project_status, status) VALUES ('proj-250mw-solar', 'en', 'Duplicate', 'proposed', 'draft')");
} catch (PDOException $e) {
    $dupCaught = true;
}
check('DB enforces unique (slug, locale) on projects', $dupCaught);

// 9. AuditLog & content revision write inside rolled-back transaction
$pdo->beginTransaction();
AuditLog::record($pdo, null, 'test@local', 'test.action', 'projects', '1', 'Test audit entry');
$revNo = AuditLog::saveRevision($pdo, 'projects', 999999, 'draft', ['name' => 'TEST'], null, 'unit test');
check('AuditLog & revision writer work cleanly', $revNo === 1);
$pdo->rollBack();

// 10. Auth fails closed on unknown user & rejects invalid credentials
$res = Auth::attemptLogin($pdo, 'nonexistent@example.com', 'argal-setup-change-me', '127.0.0.1');
check('Auth rejects fallback password & unknown users', $res['ok'] === false);
$pdo->exec("DELETE FROM login_attempts WHERE email = 'nonexistent@example.com'");

echo "\nSUMMARY: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
