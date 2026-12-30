<?php
declare(strict_types=1);

// Support direct access to /admin/ (real directory bypassed by .htaccess RewriteCond !-d)
if (!defined('BASE_URL')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/data.php';
    $rootDir = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/index.php'))), '/');
    define('BASE_URL', $rootDir === '/' ? '' : $rootDir);
}
if (!isset($adminRoute)) {
    $reqPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/admin/', PHP_URL_PATH);
    $basePrefix = BASE_URL . '/admin';
    $adminRoute = str_starts_with($reqPath, $basePrefix) ? trim(substr($reqPath, strlen($basePrefix)), '/') : '';
}

use Argal\AuditLog;
use Argal\Auth;
use Argal\Database;

require_once __DIR__ . '/layout.php';

// Strict security headers on ALL Admin CMS responses (no caching, no framing, no indexing)
header('Cache-Control: no-store, no-cache, must-revalidate, private');
header('Pragma: no-cache');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');

$pdo = Database::connection();
$user = Auth::currentUser();

// Handle Logout
if ($adminRoute === 'logout' && $_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    Auth::logout($pdo);
    header('Location: ' . admin_url('login'));
    exit;
}

// Public Admin route: login
if ($adminRoute === 'login') {
    if ($user !== null) {
        header('Location: ' . admin_url('dashboard'));
        exit;
    }
    require __DIR__ . '/views/login.php';
    exit;
}

// Require authentication for ALL other /admin/* routes
if ($user === null) {
    header('Location: ' . admin_url('login'));
    exit;
}

// Default /admin -> /admin/dashboard
if ($adminRoute === '') {
    header('Location: ' . admin_url('dashboard'));
    exit;
}

// Protected private file download route
if ($adminRoute === 'download') {
    if (!Auth::userCan($user, 'media.manage') && !Auth::userCan($user, 'applications.manage') && !Auth::userCan($user, 'enquiries.read')) {
        http_response_code(403);
        exit('Forbidden');
    }
    $id = (int) ($_GET['id'] ?? 0);
    $st = $pdo->prepare("SELECT * FROM media_assets WHERE id = :id");
    $st->execute([':id' => $id]);
    $asset = $st->fetch();
    if (!$asset) {
        http_response_code(404);
        exit('File not found.');
    }
    $absPath = dirname(__DIR__) . '/' . ltrim((string) $asset['storage_path'], '/');
    if (!is_file($absPath)) {
        http_response_code(404);
        exit('Stored file missing.');
    }
    AuditLog::record($pdo, (int) $user['id'], $user['email'], 'media.download', 'media_assets', (string) $id, "Downloaded {$asset['original_name']}");
    header('Content-Type: ' . $asset['mime_type']);
    header('Content-Disposition: attachment; filename="' . basename((string) $asset['original_name']) . '"');
    header('X-Content-Type-Options: nosniff');
    readfile($absPath);
    exit;
}

// Strict server-side RBAC route permission map
$routePermissions = [
    'dashboard'            => 'dashboard.view',
    'pages'                => 'content.read',
    'menus'                => 'menus.manage',
    'services'             => 'services.manage',
    'technology-divisions' => 'tech.manage',
    'projects'             => 'content.read',
    'tenders'              => 'tenders.manage',
    'investors'            => 'investors.read',
    'partners'             => 'partners.manage',
    'vendors'              => 'vendors.manage',
    'careers'              => 'jobs.manage',
    'applications'         => 'applications.manage',
    'enquiries'            => 'enquiries.read',
    'news'                 => 'news.manage',
    'resources'            => 'resources.manage',
    'media'                => 'media.manage',
    'translations'         => 'translations.manage',
    'seo'                  => 'seo.manage',
    'settings'             => 'settings.selected',
    'users-roles'          => '*',
    'audit-logs'           => 'audit.read',
];

if (!isset($routePermissions[$adminRoute])) {
    http_response_code(404);
    admin_render_layout('Not Found', $adminRoute, $user, function (): void {
        echo '<div class="bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-600">Admin module not found.</div>';
    });
    exit;
}

if (!Auth::userCan($user, $routePermissions[$adminRoute])) {
    http_response_code(403);
    admin_render_layout('Access Denied (403)', $adminRoute, $user, function (): void {
        echo '<div class="bg-red-50 border border-red-200 rounded-xl p-8 text-center text-sm text-red-800 font-medium">Access Denied (403): Your role does not have permission to access this module.</div>';
    });
    exit;
}

match ($adminRoute) {
    'dashboard' => require __DIR__ . '/views/dashboard.php',
    'pages'     => require __DIR__ . '/views/pages.php',
    'projects'  => require __DIR__ . '/views/projects.php',
    'media'     => require __DIR__ . '/views/media.php',
    'menus', 'services', 'technology-divisions', 'tenders', 'news', 'resources', 'careers'
                => require __DIR__ . '/views/entity_crud.php',
    'enquiries', 'investors', 'partners', 'vendors', 'applications'
                => require __DIR__ . '/views/inbox.php',
    'translations', 'seo', 'settings', 'users-roles', 'audit-logs'
                => require __DIR__ . '/views/governance.php',
};
