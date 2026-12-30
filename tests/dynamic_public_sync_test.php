<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

$pdo = Database::connection();
$base = 'http://localhost/argal-enterprise-php';
$passed = 0;
$failed = 0;

function dyn_ok(string $label, bool $cond): void
{
    global $passed, $failed;
    echo ($cond ? '[PASS] ' : '[FAIL] ') . $label . "\n";
    if ($cond) $passed++; else $failed++;
}

// Insert temporary published records directly in MySQL (simulating Admin publish)
$catId = (int) $pdo->query("SELECT id FROM project_categories LIMIT 1")->fetchColumn();
$locId = (int) $pdo->query("SELECT id FROM project_locations LIMIT 1")->fetchColumn();

$pdo->exec("INSERT INTO projects (slug, locale, category_id, location_id, name, project_status, status, capacity_label, description) VALUES ('dyn-check-proj', 'en', {$catId}, {$locId}, 'Dynamic Live Project Check', 'proposed', 'published', '15 MW', 'Live check')");
$pdo->exec("INSERT INTO news_articles (slug, locale, article_type, title, excerpt, body, status) VALUES ('dyn-check-news', 'en', 'news', 'Dynamic Live News Check', 'Excerpt', 'Body', 'published')");
$pdo->exec("INSERT INTO tenders (slug, tender_type, title, issuing_authority, summary, tender_status, status) VALUES ('dyn-check-tender', 'tender', 'Dynamic Live Tender Check', 'Authority', 'Summary', 'open', 'published')");
$pdo->exec("INSERT INTO job_openings (slug, locale, title, department, location_label, employment_type, summary, is_demo, status) VALUES ('dyn-check-job', 'en', 'Dynamic Live Job Check', 'Solar', 'India', 'full_time', 'Summary', 0, 'published')");

try {
    $checks = [
        ['/projects', 'Dynamic Live Project Check'],
        ['/projects/dyn-check-proj', 'Dynamic Live Project Check'],
        ['/news-media', 'Dynamic Live News Check'],
        ['/news/dyn-check-news', 'Dynamic Live News Check'],
        ['/government/tenders-prequalification', 'Dynamic Live Tender Check'],
        ['/tenders/dyn-check-tender', 'Dynamic Live Tender Check'],
        ['/careers', 'Dynamic Live Job Check'],
        ['/careers/dyn-check-job', 'Dynamic Live Job Check'],
        ['/business/solar-energy', 'opacity-55'],
    ];
    foreach ($checks as [$path, $needle]) {
        $ch = curl_init($base . $path);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5]);
        $html = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        dyn_ok("HTTP {$code} {$path} reflects '{$needle}' live", $code === 200 && str_contains($html, $needle));
    }
} finally {
    // Always clean up temporary records
    $pdo->exec("DELETE FROM projects WHERE slug='dyn-check-proj'");
    $pdo->exec("DELETE FROM news_articles WHERE slug='dyn-check-news'");
    $pdo->exec("DELETE FROM tenders WHERE slug='dyn-check-tender'");
    $pdo->exec("DELETE FROM job_openings WHERE slug='dyn-check-job'");
}

echo "\nDYNAMIC SYNC SUMMARY: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
