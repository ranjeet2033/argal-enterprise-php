<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../includes/routes_70.php';

use Argal\Database;

$pdo = Database::connection();
$allRoutes = get_routes_70();

$corp = require __DIR__ . '/content_02_11.php';
$rePower = require __DIR__ . '/content_12_29.php';
$merged = array_merge($corp, $rePower);

if (count($merged) !== 28) {
    fwrite(STDERR, "Expected 28 content definitions (Routes 02-29), got " . count($merged) . "\n");
    exit(1);
}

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

$seededPages = 0;
$seededSections = 0;

foreach ($merged as $routeKey => $content) {
    if (!isset($allRoutes[$routeKey])) {
        fwrite(STDERR, "Route key missing in routes_70.php: {$routeKey}\n");
        exit(1);
    }
    $meta = $allRoutes[$routeKey];
    $dbSlug = str_replace('/', '-', $routeKey);
    $pageType = match (true) {
        str_starts_with($routeKey, 'about') => 'about',
        in_array($routeKey, ['business/renewable-energy', 'business/solar-energy', 'business/wind-energy'], true) => 'vertical',
        default => 'service',
    };

    $pageUpsert->execute([
        ':slug'    => $dbSlug,
        ':rp'      => $meta['route'],
        ':pt'      => $pageType,
        ':title'   => $meta['title'],
        ':summary' => $meta['objective'],
        ':status'  => $content['status'],
        ':ver'     => $content['verification'],
        ':st'      => $meta['seo_title'],
        ':sd'      => $meta['meta_desc'],
        ':schema'  => $content['schema'],
        ':so'      => (int) $meta['no'],
    ]);

    $pidStmt = $pdo->prepare("SELECT id FROM pages WHERE route_path = :rp AND locale = 'en' LIMIT 1");
    $pidStmt->execute([':rp' => $meta['route']]);
    $pageId = (int) $pidStmt->fetchColumn();

    if ($pageId <= 0) {
        continue;
    }

    foreach ($content['sections'] as $idx => [$secKey, $blockType, $heading, $body]) {
        $secUpsert->execute([
            ':pid' => $pageId,
            ':sk'  => $secKey,
            ':bt'  => $blockType,
            ':hd'  => $heading,
            ':cj'  => json_encode([
                'body' => $body,
                'project_filter' => $content['project_filter'] ?? 'All',
            ], JSON_UNESCAPED_UNICODE),
            ':so'  => $idx + 1,
        ]);
        $seededSections++;
    }
    $seededPages++;
}

echo "OK: Seeded {$seededPages} CMS pages (Routes 02-29) and {$seededSections} structured sections.\n";
