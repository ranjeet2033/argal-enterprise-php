<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/routes_70.php';
require_once __DIR__ . '/includes/components.php';

// Dynamic base path detection (works on root domain AND /argal-enterprise-php/ subdirectory)
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$rawUriPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($scriptDir !== '' && str_starts_with($rawUriPath, $scriptDir)) {
    $rawUriPath = substr($rawUriPath, strlen($scriptDir));
}
$reqPath = trim($rawUriPath, '/');
$pageParam = trim((string) ($_GET['page'] ?? ''), '/');
$slug = $pageParam !== '' ? $pageParam : ($reqPath === 'index.php' ? '' : $reqPath);

// Locale subpath prefix strategy: supports /en/... and /hi/... (preserves unprefixed default routes)
// Future locales (ar, fr, sw) are intentionally NOT activated until approved translations exist.
if (preg_match('#^(en|hi)(?:/(.*))?$#', $slug, $lm)) {
    $CURRENT_LANG = $lm[1];
    $_SESSION['lang'] = $lm[1];
    $slug = trim((string) ($lm[2] ?? ''), '/');
}

define('BASE_URL', $scriptDir);

// Dispatch /admin and nested /admin/* routes to the secure Admin CMS
if ($slug === 'admin' || str_starts_with($slug, 'admin/')) {
    $adminRoute = trim(substr($slug, strlen('admin')), '/');
    require __DIR__ . '/admin/index.php';
    exit;
}

$cms = load_cms();
$allRoutes = get_routes_70();

// Legacy route aliases from prototype -> canonical 70-page routes
$legacyMap = [
    'renewable-energy' => 'business/renewable-energy',
    'power-grid' => 'business/transmission-lines',
    'infrastructure' => 'business/infrastructure',
    'epc-engineering' => 'business/models/epc-turnkey',
    'investors-partners' => 'investors',
    'contact-careers' => 'contact',
];
if (isset($legacyMap[$slug])) {
    $slug = $legacyMap[$slug];
}

// Check dedicated handcrafted views first, then 70-route template, search, detail views, or 404
$customViews = [
    '' => 'pages/home.php',
    'projects' => 'pages/projects.php',
    'global-presence' => 'pages/global-presence.php',
];

$route = '/' . $slug;
$pageMeta = null;
$pageMetaDesc = null;
$detailKind = null;
$detailSlug = null;

if (isset($allRoutes[$slug])) {
    $pageMeta = $allRoutes[$slug];
    $route = $pageMeta['route'];
    $pageTitle = $pageMeta['seo_title'];
    $pageMetaDesc = $pageMeta['meta_desc'];
    $viewFile = $customViews[$slug] ?? 'pages/template_page.php';
} elseif ($slug === 'search') {
    $route = '/search';
    $pageTitle = 'Search | Argal Renewable Energy & Infrastructure Development Pvt. Ltd.';
    $viewFile = 'pages/search.php';
} elseif ($slug === 'business') {
    $route = '/business';
    $pageTitle = 'Business Verticals & Sectors | Argal Renewable Energy & Infrastructure Development Pvt. Ltd.';
    $viewFile = 'pages/business_hub.php';
} elseif ($slug === 'media-gallery') {
    $route = '/media-gallery';
    $pageTitle = 'Media & Photo Gallery | Argal Renewable Energy & Infrastructure Development Pvt. Ltd.';
    $viewFile = 'pages/media_gallery.php';
} elseif ($slug === 'legal') {
    $route = '/legal';
    $pageTitle = 'Legal & Governance Policies | Argal Renewable Energy & Infrastructure Development Pvt. Ltd.';
    $viewFile = 'pages/legal_hub.php';
} elseif ($slug === 'sitemap') {
    $route = '/sitemap';
    $pageTitle = 'Complete Website Sitemap | Argal Renewable Energy & Infrastructure Development Pvt. Ltd.';
    $viewFile = 'pages/html_sitemap.php';
} elseif (preg_match('#^(projects|news|careers|tenders|legal)/([a-z0-9-]+)$#', $slug, $m)) {
    $detailKind = $m[1];
    $detailSlug = $m[2];
    $route = '/' . $slug;
    $pageTitle = ucwords(str_replace('-', ' ', $detailSlug)) . ' | Argal Renewable Energy';
    // Pre-validate existence BEFORE header.php sends output so real HTTP 404 is returned (no soft-404!)
    $exists = false;
    if ($detailKind === 'projects') {
        foreach (($cms['projects'] ?? []) as $pr) {
            if (($pr['id'] ?? '') === $detailSlug) { $exists = true; break; }
        }
    } elseif ($detailKind === 'careers') {
        foreach (($cms['jobs'] ?? []) as $j) {
            if (($j['id'] ?? '') === $detailSlug) { $exists = true; break; }
        }
    } elseif ($detailKind === 'legal') {
        $exists = in_array($detailSlug, ['privacy-policy', 'terms-conditions', 'disclaimer', 'cookie-policy'], true);
    }
    if (!$exists) {
        try {
            $dPdo = Argal\Database::connection();
            $tbl = match ($detailKind) {
                'projects' => ['projects', 'slug'],
                'news'     => ['news_articles', 'slug'],
                'tenders'  => ['tenders', 'slug'],
                'careers'  => ['job_openings', 'slug'],
                'legal'    => ['legal_pages', 'slug'],
            };
            $q = $dPdo->prepare("SELECT 1 FROM {$tbl[0]} WHERE {$tbl[1]} = :s" . ($detailKind === 'legal' ? '' : " AND status = 'published'") . " LIMIT 1");
            $q->execute([':s' => $detailSlug]);
            $exists = (bool) $q->fetchColumn();
        } catch (Throwable $e) {
            $exists = false;
        }
    }
    if ($exists) {
        $viewFile = 'pages/detail.php';
    } else {
        http_response_code(404);
        $route = '/404';
        $pageTitle = 'Page Not Found (404) | Argal Renewable Energy';
        $viewFile = 'pages/404.php';
    }
} else {
    http_response_code(404);
    $route = '/404';
    $pageTitle = 'Page Not Found (404) | Argal Renewable Energy';
    $viewFile = 'pages/404.php';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/' . $viewFile;
require __DIR__ . '/includes/footer.php';
