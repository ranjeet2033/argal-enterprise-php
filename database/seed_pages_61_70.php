<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../includes/routes_70.php';

use Argal\Database;

$pdo = Database::connection();
$allRoutes = get_routes_70();
$content = require __DIR__ . '/content_61_70.php';

// Also ensure Route 01 ('/' Home) exists in pages table so literally ALL 70/70 routes live in MySQL
$content[''] = [
    'status' => 'draft',
    'verification' => 'draft_copy',
    'schema' => 'Organization',
    'project_filter' => 'All',
    'sections' => [
        ['overview', 'intro', 'Engineering Clean Energy & Next-Generation Infrastructure', 'Delivering integrated renewable energy, power transmission, engineering and infrastructure development solutions for India\'s evolving energy ecosystem and global markets.'],
    ],
];

$pageUpsert = $pdo->prepare(
    "INSERT INTO pages (slug, route_path, locale, page_type, title, summary, status, verification_status, seo_title, seo_description, schema_type, sort_order)
     VALUES (:slug, :rp, 'en', :pt, :title, :summary, :status, :ver, :st, :sd, :schema, :so)
     ON DUPLICATE KEY UPDATE
       title = VALUES(title),
       summary = VALUES(summary),
       verification_status = VALUES(verification_status),
       seo_title = VALUES(seo_title),
       seo_description = VALUES(seo_description),
       schema_type = VALUES(schema_type),
       sort_order = VALUES(sort_order)"
);

$secUpsert = $pdo->prepare(
    "INSERT INTO page_sections (page_id, section_key, block_type, heading, content_json, sort_order, status)
     VALUES (:pid, :sk, :bt, :hd, :cj, :so, 'draft')
     ON DUPLICATE KEY UPDATE
       block_type = VALUES(block_type),
       heading = VALUES(heading),
       content_json = VALUES(content_json),
       sort_order = VALUES(sort_order)"
);

$typeMap = [
    '' => 'core',
    'government-institutional' => 'government',
    'government/tenders-prequalification' => 'government',
    'investors' => 'investor',
    'global-presence' => 'global',
    'partnerships' => 'partner',
    'partners-vendors' => 'partner',
    'careers' => 'career',
    'news-media' => 'news',
    'resources' => 'resource',
    'contact' => 'contact',
];

$seededPages = 0;
$seededSections = 0;
foreach ($content as $routeKey => $c) {
    $meta = $allRoutes[$routeKey];
    $dbSlug = $routeKey === '' ? 'home' : str_replace('/', '-', $routeKey);
    $pageUpsert->execute([
        ':slug'    => $dbSlug,
        ':rp'      => $meta['route'],
        ':pt'      => $typeMap[$routeKey] ?? 'core',
        ':title'   => $meta['title'],
        ':summary' => $meta['objective'],
        ':status'  => $c['status'],
        ':ver'     => $c['verification'],
        ':st'      => $meta['seo_title'],
        ':sd'      => $meta['meta_desc'],
        ':schema'  => $c['schema'],
        ':so'      => (int) $meta['no'],
    ]);

    $pidStmt = $pdo->prepare("SELECT id FROM pages WHERE route_path = :rp AND locale = 'en' LIMIT 1");
    $pidStmt->execute([':rp' => $meta['route']]);
    $pageId = (int) $pidStmt->fetchColumn();

    foreach ($c['sections'] as $idx => [$secKey, $blockType, $heading, $body]) {
        $secUpsert->execute([
            ':pid' => $pageId,
            ':sk'  => $secKey,
            ':bt'  => $blockType,
            ':hd'  => $heading,
            ':cj'  => json_encode(['body' => $body, 'project_filter' => $c['project_filter'] ?? 'All'], JSON_UNESCAPED_UNICODE),
            ':so'  => $idx + 1,
        ]);
        $seededSections++;
    }
    $seededPages++;
}

echo "OK: Seeded {$seededPages} CMS pages (Home + Routes 61-70) and {$seededSections} sections.\n";
