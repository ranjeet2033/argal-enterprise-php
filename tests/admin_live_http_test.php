<?php
declare(strict_types=1);

$base = 'http://localhost/argal-enterprise-php';
$cookieFile = tempnam(sys_get_temp_dir(), 'argal_adm_');

function http_get(string $url, string $cookieFile): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEFILE => $cookieFile,
        CURLOPT_COOKIEJAR => $cookieFile,
        CURLOPT_TIMEOUT => 8,
    ]);
    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, $body];
}

function http_post(string $url, array $fields, string $cookieFile): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($fields),
        CURLOPT_COOKIEFILE => $cookieFile,
        CURLOPT_COOKIEJAR => $cookieFile,
        CURLOPT_TIMEOUT => 8,
    ]);
    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, $body];
}

// 1. Fetch login page & CSRF token
[$code, $loginHtml] = http_get("{$base}/admin/login", $cookieFile);
if ($code !== 200 || !preg_match('/name="csrf_token" value="([^"]+)"/', $loginHtml, $m)) {
    fwrite(STDERR, "FAIL: Could not fetch CSRF token on /admin/login (HTTP {$code})\n");
    exit(1);
}
$csrf = $m[1];
echo "[PASS] GET /admin/login -> HTTP 200 (CSRF token extracted)\n";

// 2. Real authenticated login
[$lCode, ] = http_post("{$base}/admin/login", [
    'csrf_token' => $csrf,
    'email' => 'argalrenewableenergy@gmail.com',
    'password' => 'Argal@2026#Admin',
], $cookieFile);
if ($lCode !== 302) {
    fwrite(STDERR, "FAIL: Admin login returned HTTP {$lCode}, expected 302 redirect to dashboard\n");
    exit(1);
}
echo "[PASS] POST /admin/login -> HTTP 302 (Authenticated session created)\n";

// 3. Test EVERY essential admin module live!
$modules = [
    '/admin/dashboard' => 'Live Operations',
    '/admin/pages' => 'All Pages',
    '/admin/pages?edit=1' => 'Edit Page:',
    '/admin/projects' => 'Projects in MySQL',
    '/admin/projects?edit=1' => 'Edit Project:',
    '/admin/tenders' => 'Tenders',
    '/admin/news' => 'News',
    '/admin/resources' => 'Resources',
    '/admin/media' => 'Media Library',
    '/admin/enquiries' => 'Enquiries Inbox',
    '/admin/vendors' => 'Vendors',
    '/admin/careers' => 'Careers',
    '/admin/applications' => 'Job Applications',
    '/admin/translations' => 'Translation Coverage',
    '/admin/settings' => 'Save Settings',
    '/admin/users-roles' => 'System Roles',
    '/admin/audit-logs' => 'Audit Logs',
];

$passed = 2;
$failed = 0;

foreach ($modules as $path => $expectedText) {
    [$mCode, $mHtml] = http_get("{$base}{$path}", $cookieFile);
    $hasErr = str_contains($mHtml, 'Fatal error') || str_contains($mHtml, 'Parse error') || str_contains($mHtml, 'Warning:') || str_contains($mHtml, 'Notice:');
    $hasText = stripos($mHtml, $expectedText) !== false;
    if ($mCode === 200 && !$hasErr && $hasText) {
        echo "[PASS] HTTP 200 {$path} (clean, verified '{$expectedText}')\n";
        $passed++;
    } else {
        echo "[FAIL] HTTP {$mCode} {$path} (phpErr=" . ($hasErr ? 'YES' : 'NO') . ", hasExpected=" . ($hasText ? 'YES' : 'NO') . ")\n";
        $failed++;
    }
}

// Clean up temp cookie jar
@unlink($cookieFile);

echo "\nLIVE ADMIN TEST SUMMARY: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
