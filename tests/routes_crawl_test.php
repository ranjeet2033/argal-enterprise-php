<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/routes_70.php';

$base = 'http://localhost/argal-enterprise-php';
$routes = get_routes_70();
$ok = 0;
$failed = [];

foreach ($routes as $r) {
    $url = $base . ($r['route'] === '/' ? '/' : $r['route']);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
    ]);
    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $hasPhpErr = str_contains($body, 'Fatal error') || str_contains($body, 'Parse error') || str_contains($body, 'Warning:');
    $hasH1 = (bool) preg_match('/<h1\b/i', $body);
    if ($code === 200 && !$hasPhpErr && $hasH1) {
        $ok++;
    } else {
        $failed[] = "{$code} {$url} (err=" . ($hasPhpErr ? 'Y' : 'N') . ", h1=" . ($hasH1 ? 'Y' : 'N') . ")";
    }
}

echo "70-ROUTE CRAWL: {$ok}/" . count($routes) . " passed (HTTP 200, no PHP errors, has <h1>)\n";

$extras = [
    ['/search?q=solar', 200],
    ['/projects/proj-250mw-solar', 200],
    ['/careers/job-1', 200],
    ['/legal/privacy-policy', 200],
    ['/definitely-not-a-page', 404],
];
$extraOk = 0;
foreach ($extras as [$path, $expect]) {
    $url = $base . $path;
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5]);
    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code === $expect) {
        echo "[PASS] {$code} {$path}\n";
        $extraOk++;
    } else {
        echo "[FAIL] got {$code} expected {$expect} for {$path}\n";
        $failed[] = "extra {$path}";
    }
}

if (!empty($failed)) {
    echo "FAILED:\n" . implode("\n", $failed) . "\n";
    exit(1);
}
echo "ALL CHECKS PASSED.\n";
