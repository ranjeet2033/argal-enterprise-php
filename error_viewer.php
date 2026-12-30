<?php
// Temporary Diagnostic & Error Log Viewer for Argal Live Server
// DELETE THIS FILE IMMEDIATELY AFTER FIXING THE HTTP 500 ERROR.
// Access: https://argalrenewableenergy.com/error_viewer.php?key=argal_diag_2026

$REQUIRED_KEY = 'argal_diag_2026';
if (!isset($_GET['key']) || !hash_equals($REQUIRED_KEY, (string)$_GET['key'])) {
    http_response_code(403);
    exit('403 Forbidden');
}

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate, private');

$root = __DIR__;
echo "=== ARGAL LIVE ERROR DIAGNOSTIC ===\n";
echo "Time: " . date('Y-m-d H:i:s T') . "\n";
echo "PHP Version: " . PHP_VERSION . " (" . PHP_SAPI . ")\n";
echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "\n";
echo "Script Dir: " . $root . "\n";
echo "ini error_log: " . (ini_get('error_log') ?: '(empty)') . "\n";
echo "ini log_errors: " . ini_get('log_errors') . "\n";
echo "ini display_errors: " . ini_get('display_errors') . "\n\n";

echo "=== 1. REQUIRED PHP EXTENSIONS ===\n";
foreach (['pdo', 'pdo_mysql', 'mbstring', 'json', 'fileinfo', 'session', 'openssl'] as $ext) {
    echo " - $ext: " . (extension_loaded($ext) ? 'OK' : 'MISSING!') . "\n";
}

echo "\n=== 2. CRITICAL FILE CHECK (BOM / STRAY CHARS) ===\n";
$checkFiles = [
    'config.php',
    'index.php',
    'admin/index.php',
    'admin/layout.php',
    'admin/views/login.php',
    'src/bootstrap.php',
    'src/Database.php',
    'src/Auth.php',
    'src/AuditLog.php',
    'src/Env.php',
    '.env',
    '.htaccess',
];
foreach ($checkFiles as $rel) {
    $abs = $root . '/' . $rel;
    if (!is_file($abs)) {
        echo " - $rel: MISSING!\n";
        continue;
    }
    $raw = file_get_contents($abs);
    $hex = strtoupper(implode(' ', str_split(bin2hex(substr($raw, 0, 10)), 2)));
    $warn = '';
    if (strncmp($raw, "\xEF\xBB\xBF", 3) === 0) $warn = ' [UTF-8 BOM!]';
    elseif (str_ends_with($rel, '.php') && !str_starts_with($raw, '<?php')) $warn = ' [OUTPUT BEFORE <?php!]';
    echo " - $rel: EXISTS (" . strlen($raw) . " bytes) first=[$hex]$warn\n";
}

echo "\n=== 3. BOOTSTRAP & DATABASE CHECK ===\n";
try {
    require_once $root . '/config.php';
    echo " - config.php loaded: OK\n";
    echo " - BASE_URL: " . (defined('BASE_URL') ? BASE_URL : '(not defined)') . "\n";
    echo " - DB_HOST: " . (Argal\Env::get('DB_HOST', '(default)') ?: '(empty)') . "\n";
    echo " - DB_NAME: " . (Argal\Env::get('DB_NAME', '(default)') ?: '(empty)') . "\n";
    echo " - DB_USER set: " . (Argal\Env::get('DB_USER', '') !== '' ? 'YES' : 'NO') . "\n";

    $pdo = Argal\Database::connection();
    echo " - MySQL Connection: OK\n";

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo " - Total Tables: " . count($tables) . "\n";
    $need = ['users', 'roles', 'login_attempts', 'audit_logs', 'pages', 'page_sections', 'projects', 'site_settings', 'enquiries', 'media_assets'];
    foreach ($need as $t) {
        echo "   * table `$t`: " . (in_array($t, $tables, true) ? 'OK' : 'MISSING!') . "\n";
    }
    if (in_array('users', $tables, true)) {
        echo " - Users count: " . $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() . "\n";
    }
} catch (Throwable $e) {
    echo " - ERROR: " . get_class($e) . ": " . $e->getMessage() . "\n";
    echo " - AT: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\n=== 4. PHP ERROR LOG FILES (LAST 120 LINES) ===\n";
$candidates = array_unique(array_filter([
    ini_get('error_log') ?: null,
    $root . '/error_log',
    $root . '/admin/error_log',
    $root . '/storage/error.log',
    $root . '/storage/php_errors.log',
    dirname($root) . '/error_log',
    dirname($root) . '/logs/error_log',
    dirname($root) . '/logs/php_error.log',
]));

$foundAny = false;
foreach ($candidates as $logPath) {
    if (is_file($logPath) && is_readable($logPath)) {
        $foundAny = true;
        echo "\n--- LOG: $logPath (" . filesize($logPath) . " bytes) ---\n";
        $lines = @file($logPath, FILE_IGNORE_NEW_LINES);
        if (is_array($lines)) {
            $tail = array_slice($lines, -120);
            echo implode("\n", $tail) . "\n";
        } else {
            echo "(unable to read lines)\n";
        }
    }
}
if (!$foundAny) {
    echo "No readable error_log file found in standard paths.\n";
    echo "Tip: Ask hosting support for the exact error_log path or check cPanel -> Errors / Hostinger -> PHP Error Log.\n";
}

echo "\n=== 5. ADMIN FOLDER CHECK ===\n";
echo " - admin/.htaccess exists: " . (is_file($root . '/admin/.htaccess') ? 'YES' : 'NO') . "\n";
echo " - storage/private_uploads writable: " . (is_dir($root . '/storage/private_uploads') && is_writable($root . '/storage/private_uploads') ? 'YES' : 'NO/MISSING') . "\n";
echo " - uploads writable: " . (is_dir($root . '/uploads') && is_writable($root . '/uploads') ? 'YES' : 'NO/MISSING') . "\n";

echo "\n=== REMINDER: DELETE error_viewer.php IMMEDIATELY AFTER FIXING! ===\n";
