<?php
declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

use Argal\Database;
use Argal\Env;

$baseUrl = rtrim(Env::get('APP_URL', 'https://argalrenewableenergy.com'), '/');

header('Content-Type: application/xml; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

try {
    $pdo = Database::connection();

    // Only PUBLISHED public pages
    $pages = $pdo->query("SELECT route_path, locale, updated_at FROM pages WHERE status = 'published' AND noindex = 0 ORDER BY sort_order ASC")->fetchAll();
    foreach ($pages as $p) {
        $loc = $baseUrl . ($p['route_path'] === '/' ? '/' : $p['route_path']);
        $lastmod = substr((string) $p['updated_at'], 0, 10);
        echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><lastmod>{$lastmod}</lastmod></url>\n";
    }

    // Only PUBLISHED projects
    $projs = $pdo->query("SELECT slug, updated_at FROM projects WHERE status = 'published' AND is_demo = 0")->fetchAll();
    foreach ($projs as $pr) {
        $loc = $baseUrl . '/projects/' . $pr['slug'];
        $lastmod = substr((string) $pr['updated_at'], 0, 10);
        echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><lastmod>{$lastmod}</lastmod></url>\n";
    }

    // Only PUBLISHED news
    $news = $pdo->query("SELECT slug, updated_at FROM news_articles WHERE status = 'published' AND is_demo = 0")->fetchAll();
    foreach ($news as $n) {
        $loc = $baseUrl . '/news/' . $n['slug'];
        $lastmod = substr((string) $n['updated_at'], 0, 10);
        echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><lastmod>{$lastmod}</lastmod></url>\n";
    }

    // Only PUBLISHED tenders
    $tenders = $pdo->query("SELECT slug, updated_at FROM tenders WHERE status = 'published' AND is_demo = 0")->fetchAll();
    foreach ($tenders as $t) {
        $loc = $baseUrl . '/tenders/' . $t['slug'];
        $lastmod = substr((string) $t['updated_at'], 0, 10);
        echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><lastmod>{$lastmod}</lastmod></url>\n";
    }

    // Only PUBLISHED legal pages
    $legal = $pdo->query("SELECT slug, updated_at FROM legal_pages WHERE status = 'published'")->fetchAll();
    foreach ($legal as $l) {
        $loc = $baseUrl . '/legal/' . $l['slug'];
        $lastmod = substr((string) $l['updated_at'], 0, 10);
        echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><lastmod>{$lastmod}</lastmod></url>\n";
    }
} catch (Throwable $e) {
    // Emit empty valid urlset on DB failure — never leak stack traces
}

echo "</urlset>\n";
