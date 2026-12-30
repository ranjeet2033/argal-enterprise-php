<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

$base = 'http://localhost/argal-enterprise-php';
$cookieFile = tempnam(sys_get_temp_dir(), 'argal_e2e_');
$pdo = Database::connection();
$passed = 0;
$failed = 0;

function e2e_ok(string $label, bool $cond, string $detail = ''): void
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

function req_get(string $url, string $cookieFile): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_COOKIEFILE => $cookieFile, CURLOPT_COOKIEJAR => $cookieFile, CURLOPT_TIMEOUT => 8]);
    $b = (string) curl_exec($ch);
    $c = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$c, $b];
}

function req_post(string $url, array $fields, string $cookieFile): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($fields), CURLOPT_COOKIEFILE => $cookieFile, CURLOPT_COOKIEJAR => $cookieFile, CURLOPT_TIMEOUT => 8]);
    $b = (string) curl_exec($ch);
    $c = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$c, $b];
}

// 1. Login with CSRF
[, $lh] = req_get("{$base}/admin/login", $cookieFile);
preg_match('/name="csrf_token" value="([^"]+)"/', $lh, $m);
$csrf = $m[1] ?? '';
[$lc,] = req_post("{$base}/admin/login", ['csrf_token' => $csrf, 'email' => 'argalrenewableenergy@gmail.com', 'password' => 'Argal@2026#Admin'], $cookieFile);
e2e_ok('Live login succeeds (HTTP 302)', $lc === 302);

// 2. PAGES: Create -> Update -> Add Section -> Update Section -> Delete Section -> Delete Page
req_post("{$base}/admin/pages", ['csrf_token' => $csrf, 'action' => 'save_page', 'id' => 0, 'title' => 'E2E Test Page', 'slug' => 'e2e-live-page', 'route_path' => '/e2e-live-page', 'locale' => 'en', 'page_type' => 'core', 'summary' => 'Test'], $cookieFile);
$pid = (int) $pdo->query("SELECT id FROM pages WHERE slug='e2e-live-page'")->fetchColumn();
e2e_ok('POST /admin/pages Create persisted in MySQL', $pid > 0);

req_post("{$base}/admin/pages", ['csrf_token' => $csrf, 'action' => 'save_page', 'id' => $pid, 'redirect_id' => $pid, 'title' => 'E2E Updated Page', 'slug' => 'e2e-live-page', 'route_path' => '/e2e-live-page', 'locale' => 'en', 'page_type' => 'core', 'summary' => 'Updated'], $cookieFile);
e2e_ok('POST /admin/pages Update persisted in MySQL', $pdo->query("SELECT title FROM pages WHERE id={$pid}")->fetchColumn() === 'E2E Updated Page');

req_post("{$base}/admin/pages", ['csrf_token' => $csrf, 'action' => 'add_section', 'page_id' => $pid, 'redirect_id' => $pid, 'section_key' => 'e2e-sec', 'block_type' => 'content', 'heading' => 'Sec Old', 'body' => 'Old body'], $cookieFile);
$sid = (int) $pdo->query("SELECT id FROM page_sections WHERE page_id={$pid} AND section_key='e2e-sec'")->fetchColumn();
e2e_ok('POST /admin/pages add_section persisted in MySQL', $sid > 0);

req_post("{$base}/admin/pages", ['csrf_token' => $csrf, 'action' => 'update_section', 'section_id' => $sid, 'redirect_id' => $pid, 'heading' => 'Sec New', 'body' => 'New body'], $cookieFile);
e2e_ok('POST /admin/pages update_section persisted in MySQL', $pdo->query("SELECT heading FROM page_sections WHERE id={$sid}")->fetchColumn() === 'Sec New');

req_post("{$base}/admin/pages", ['csrf_token' => $csrf, 'action' => 'delete_section', 'section_id' => $sid, 'redirect_id' => $pid], $cookieFile);
e2e_ok('POST /admin/pages delete_section removed row', (int) $pdo->query("SELECT COUNT(*) FROM page_sections WHERE id={$sid}")->fetchColumn() === 0);

req_post("{$base}/admin/pages", ['csrf_token' => $csrf, 'action' => 'delete_page', 'id' => $pid], $cookieFile);
e2e_ok('POST /admin/pages delete_page removed row', (int) $pdo->query("SELECT COUNT(*) FROM pages WHERE id={$pid}")->fetchColumn() === 0);

// 3. PROJECTS: Create -> Update -> Delete
$catId = (int) $pdo->query("SELECT id FROM project_categories LIMIT 1")->fetchColumn();
$locId = (int) $pdo->query("SELECT id FROM project_locations LIMIT 1")->fetchColumn();
req_post("{$base}/admin/projects", ['csrf_token' => $csrf, 'action' => 'save_project', 'id' => 0, 'name' => 'E2E Proj Old', 'slug' => 'e2e-live-proj', 'category_id' => $catId, 'location_id' => $locId, 'project_status' => 'proposed', 'award_status' => '', 'workflow_status' => 'draft', 'capacity_label' => '10 MW', 'description' => 'Desc'], $cookieFile);
$prid = (int) $pdo->query("SELECT id FROM projects WHERE slug='e2e-live-proj'")->fetchColumn();
e2e_ok('POST /admin/projects Create persisted in MySQL', $prid > 0);

req_post("{$base}/admin/projects", ['csrf_token' => $csrf, 'action' => 'save_project', 'id' => $prid, 'name' => 'E2E Proj Updated', 'slug' => 'e2e-live-proj', 'category_id' => $catId, 'location_id' => $locId, 'project_status' => 'proposed', 'award_status' => '', 'workflow_status' => 'draft', 'capacity_label' => '20 MW', 'description' => 'Desc 2'], $cookieFile);
e2e_ok('POST /admin/projects Update persisted in MySQL', $pdo->query("SELECT name FROM projects WHERE id={$prid}")->fetchColumn() === 'E2E Proj Updated');

req_post("{$base}/admin/projects", ['csrf_token' => $csrf, 'action' => 'delete_project', 'id' => $prid], $cookieFile);
e2e_ok('POST /admin/projects Delete removed row', (int) $pdo->query("SELECT COUNT(*) FROM projects WHERE id={$prid}")->fetchColumn() === 0);

// 4. ENTITY CRUD MODULES: Tenders, News, Resources, Careers (live POST Create -> Update -> Delete)
$entityTests = [
    ['tenders', 'tenders', 'title', ['title' => 'E2E Tender', 'slug' => 'e2e-tender', 'tender_type' => 'tender', 'tender_status' => 'upcoming', 'summary' => 'S'], 'E2E Tender Updated'],
    ['news', 'news_articles', 'title', ['title' => 'E2E News', 'slug' => 'e2e-news', 'article_type' => 'news', 'body' => 'Body text'], 'E2E News Updated'],
    ['resources', 'corporate_resources', 'title', ['title' => 'E2E Resource', 'slug' => 'e2e-res', 'resource_category' => 'brochure', 'description' => 'Desc'], 'E2E Resource Updated'],
    ['careers', 'job_openings', 'title', ['title' => 'E2E Job', 'slug' => 'e2e-job', 'department' => 'Solar', 'location_label' => 'India', 'employment_type' => 'full_time', 'summary' => 'S'], 'E2E Job Updated'],
];

foreach ($entityTests as [$route, $tbl, $col, $data, $updatedTitle]) {
    req_post("{$base}/admin/{$route}", array_merge(['csrf_token' => $csrf, 'action' => 'save', 'id' => 0], $data), $cookieFile);
    $rid = (int) $pdo->query("SELECT id FROM {$tbl} WHERE slug='" . $data['slug'] . "'")->fetchColumn();
    e2e_ok("POST /admin/{$route} Create persisted", $rid > 0);

    $updData = $data;
    $updData[$col] = $updatedTitle;
    req_post("{$base}/admin/{$route}", array_merge(['csrf_token' => $csrf, 'action' => 'save', 'id' => $rid], $updData), $cookieFile);
    e2e_ok("POST /admin/{$route} Update persisted", $pdo->query("SELECT `{$col}` FROM {$tbl} WHERE id={$rid}")->fetchColumn() === $updatedTitle);

    req_post("{$base}/admin/{$route}", ['csrf_token' => $csrf, 'action' => 'delete', 'id' => $rid], $cookieFile);
    e2e_ok("POST /admin/{$route} Delete removed row", (int) $pdo->query("SELECT COUNT(*) FROM {$tbl} WHERE id={$rid}")->fetchColumn() === 0);
}

// Cleanup audit logs from E2E synthetic rows
$pdo->exec("DELETE FROM audit_logs WHERE summary LIKE '%E2E%' OR entity_type IN ('page_sections') AND summary LIKE '%Sec New%'");
@unlink($cookieFile);

echo "\nLIVE HTTP POST CRUD E2E SUMMARY: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
