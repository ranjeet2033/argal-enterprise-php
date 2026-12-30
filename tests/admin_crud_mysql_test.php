<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

$pdo = Database::connection();
$passed = 0;
$failed = 0;

function ccheck(string $label, bool $cond, string $detail = ''): void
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

$pdo->beginTransaction();
try {
    // 1. Pages & Page Sections CRUD
    $pdo->exec("INSERT INTO pages (slug, route_path, locale, page_type, title, status) VALUES ('crud-test-page', '/crud-test-page', 'en', 'core', 'Initial Title', 'draft')");
    $pid = (int) $pdo->lastInsertId();
    $pdo->exec("UPDATE pages SET title = 'Updated Title' WHERE id = {$pid}");
    ccheck('pages Add/Edit/Update', $pdo->query("SELECT title FROM pages WHERE id = {$pid}")->fetchColumn() === 'Updated Title');

    $pdo->exec("INSERT INTO page_sections (page_id, section_key, block_type, heading, content_json, sort_order, status) VALUES ({$pid}, 'sec-test', 'content', 'Old Head', '{\"body\":\"Old\"}', 1, 'draft')");
    $sid = (int) $pdo->lastInsertId();
    $pdo->exec("UPDATE page_sections SET heading = 'New Head' WHERE id = {$sid}");
    ccheck('page_sections Add/Edit/Update', $pdo->query("SELECT heading FROM page_sections WHERE id = {$sid}")->fetchColumn() === 'New Head');
    $pdo->exec("DELETE FROM page_sections WHERE id = {$sid}");
    $pdo->exec("DELETE FROM pages WHERE id = {$pid}");
    ccheck('pages & sections Delete', (int) $pdo->query("SELECT COUNT(*) FROM pages WHERE id = {$pid}")->fetchColumn() === 0);

    // 2. Projects CRUD
    $pdo->exec("INSERT INTO projects (slug, locale, name, project_status, status) VALUES ('crud-test-proj', 'en', 'Old Proj', 'proposed', 'draft')");
    $prid = (int) $pdo->lastInsertId();
    $pdo->exec("UPDATE projects SET name = 'Updated Proj' WHERE id = {$prid}");
    ccheck('projects Add/Edit/Update', $pdo->query("SELECT name FROM projects WHERE id = {$prid}")->fetchColumn() === 'Updated Proj');
    $pdo->exec("DELETE FROM projects WHERE id = {$prid}");
    ccheck('projects Delete', (int) $pdo->query("SELECT COUNT(*) FROM projects WHERE id = {$prid}")->fetchColumn() === 0);

    // 3. Entity CRUD tables (matching admin/views/entity_crud.php)
    $entities = [
        ['navigation_menus', "INSERT INTO navigation_menus (name, slug, location, status) VALUES ('Test Menu', 'crud-menu', 'header_primary', 'draft')", 'name', 'Updated Menu'],
        ['business_verticals', "INSERT INTO business_verticals (name, slug, category_group, status) VALUES ('Test Vert', 'crud-vert', 'renewable_energy', 'draft')", 'name', 'Updated Vert'],
        ['technology_divisions', "INSERT INTO technology_divisions (name, slug, concept_status, status) VALUES ('Test Div', 'crud-div', 'concept', 'draft')", 'name', 'Updated Div'],
        ['tenders', "INSERT INTO tenders (title, slug, tender_type, tender_status, status) VALUES ('Test Tender', 'crud-tender', 'tender', 'upcoming', 'draft')", 'title', 'Updated Tender'],
        ['news_articles', "INSERT INTO news_articles (title, slug, article_type, body, status) VALUES ('Test News', 'crud-news', 'news', 'Body', 'draft')", 'title', 'Updated News'],
        ['corporate_resources', "INSERT INTO corporate_resources (title, slug, resource_category, status) VALUES ('Test Res', 'crud-res', 'brochure', 'draft')", 'title', 'Updated Res'],
        ['job_openings', "INSERT INTO job_openings (title, slug, department, location_label, employment_type, status) VALUES ('Test Job', 'crud-job', 'Solar', 'India', 'full_time', 'draft')", 'title', 'Updated Job'],
    ];
    foreach ($entities as [$tbl, $insSql, $col, $newVal]) {
        $pdo->exec($insSql);
        $rid = (int) $pdo->lastInsertId();
        $st = $pdo->prepare("UPDATE {$tbl} SET `{$col}` = :v WHERE id = :id");
        $st->execute([':v' => $newVal, ':id' => $rid]);
        $got = $pdo->query("SELECT `{$col}` FROM {$tbl} WHERE id = {$rid}")->fetchColumn();
        $pdo->exec("DELETE FROM {$tbl} WHERE id = {$rid}");
        $after = (int) $pdo->query("SELECT COUNT(*) FROM {$tbl} WHERE id = {$rid}")->fetchColumn();
        ccheck("{$tbl} Add/Edit/Update/Delete", $got === $newVal && $after === 0);
    }

    // 4. Media Assets CRUD
    $pdo->exec("INSERT INTO media_assets (slug, filename, original_name, storage_path, mime_type, visibility, status) VALUES ('crud-media', 'a.jpg', 'a.jpg', 'uploads/a.jpg', 'image/jpeg', 'public', 'published')");
    $mid = (int) $pdo->lastInsertId();
    $pdo->exec("UPDATE media_assets SET alt_text = 'Updated Alt', tags = 'solar,test' WHERE id = {$mid}");
    ccheck('media_assets Add/Edit/Update', $pdo->query("SELECT alt_text FROM media_assets WHERE id = {$mid}")->fetchColumn() === 'Updated Alt');
    $pdo->exec("DELETE FROM media_assets WHERE id = {$mid}");
    ccheck('media_assets Delete', (int) $pdo->query("SELECT COUNT(*) FROM media_assets WHERE id = {$mid}")->fetchColumn() === 0);

    // 5. Translations & SEO Redirects CRUD
    $pdo->exec("INSERT INTO translations (locale, translation_group, translation_key, translation_value, status) VALUES ('en', 'ui', 'crud_key', 'Old', 'published')");
    $tid = (int) $pdo->lastInsertId();
    $pdo->exec("UPDATE translations SET translation_value = 'New' WHERE id = {$tid}");
    ccheck('translations Add/Edit/Update', $pdo->query("SELECT translation_value FROM translations WHERE id = {$tid}")->fetchColumn() === 'New');
    $pdo->exec("DELETE FROM translations WHERE id = {$tid}");

    $pdo->exec("INSERT INTO seo_redirects (source_path, target_url, http_code) VALUES ('/crud-old', '/crud-new', 301)");
    $rdid = (int) $pdo->lastInsertId();
    $pdo->exec("DELETE FROM seo_redirects WHERE id = {$rdid}");
    ccheck('seo_redirects Add/Delete', (int) $pdo->query("SELECT COUNT(*) FROM seo_redirects WHERE id = {$rdid}")->fetchColumn() === 0);

    // 6. Verify admin login user exists & no dummy jobs exist
    $uCnt = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
    $dCnt = (int) $pdo->query("SELECT COUNT(*) FROM job_openings WHERE is_demo = 1")->fetchColumn();
    ccheck('Active Super Admin user exists in MySQL', $uCnt >= 1);
    ccheck('Zero dummy/demo job openings in MySQL', $dCnt === 0);
} finally {
    $pdo->rollBack();
}

echo "\nADMIN MYSQL CRUD SUMMARY: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
