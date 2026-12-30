<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../includes/routes_70.php';

use Argal\Database;

$pdo = Database::connection();
$allRoutes = get_routes_70();
$techContent = require __DIR__ . '/content_52_59.php';

// Include route 60 (/projects) as CMS-managed portfolio hub page
$all = $techContent;
$all['projects'] = [
    'status' => 'draft',
    'verification' => 'placeholder',
    'schema' => 'CollectionPage',
    'project_filter' => 'All',
    'sections' => [
        ['overview', 'intro', 'Project Portfolio & Development Opportunities', 'Filterable CMS-driven portfolio strictly separating Proposed and Upcoming opportunities from any future awarded, ongoing, or completed assets.'],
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

$techUpsert = $pdo->prepare(
    "INSERT INTO technology_divisions (page_id, slug, locale, name, summary, concept_status, sort_order, status, seo_title, seo_description)
     VALUES (:pid, :slug, 'en', :name, :sum, 'concept', :so, 'draft', :st, :sd)
     ON DUPLICATE KEY UPDATE
       name = VALUES(name),
       summary = VALUES(summary),
       concept_status = 'concept',
       sort_order = VALUES(sort_order)"
);

$seededPages = 0;
$seededSections = 0;
$seededTech = 0;

foreach ($all as $routeKey => $content) {
    $meta = $allRoutes[$routeKey];
    $dbSlug = str_replace('/', '-', $routeKey);
    $pageType = $routeKey === 'projects' ? 'portfolio' : 'technology';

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

    if (str_starts_with($routeKey, 'technology/')) {
        $tSlug = substr($routeKey, strlen('technology/'));
        $techUpsert->execute([
            ':pid'  => $pageId,
            ':slug' => $tSlug,
            ':name' => $meta['title'],
            ':sum'  => $meta['objective'],
            ':so'   => (int) $meta['no'] - 52,
            ':st'   => $meta['seo_title'],
            ':sd'   => $meta['meta_desc'],
        ]);
        $seededTech++;
    }
    $seededPages++;
}

echo "OK: Seeded {$seededPages} CMS pages (Routes 52-60), {$seededSections} sections, and {$seededTech} technology_divisions (all Concept/Draft).\n";
