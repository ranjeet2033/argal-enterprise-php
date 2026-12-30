c<?php
declare(strict_types=1);

// Block direct HTTP execution of config.php
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit('Forbidden');
}

// Harden PHP runtime error & session behavior (never leak stack traces to visitors)
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
header_remove('X-Powered-By');

require_once __DIR__ . '/src/bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'name' => Argal\Env::get('SESSION_NAME', 'argal_sess'),
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => Argal\Env::bool('SESSION_SECURE_COOKIE', false),
        'use_strict_mode' => true,
    ]);
}

// Simple .env loader (no external dependencies required)
$envFile = __DIR__ . '/.env';
if (is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        if ($k !== '' && getenv($k) === false) {
            putenv("$k=$v");
            $_ENV[$k] = $v;
        }
    }
}

define('DATA_FILE', __DIR__ . '/data/cms_store.json');
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('CONTACT_EMAIL', getenv('CONTACT_EMAIL') ?: 'argalrenewableenergy@gmail.com');
define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: 'argalrenewableenergy@gmail.com');
define('ADMIN_PASSWORD_HASH', getenv('ADMIN_PASSWORD_HASH') ?: '');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['spam_a'], $_SESSION['spam_b'])) {
    $_SESSION['spam_a'] = random_int(2, 8);
    $_SESSION['spam_b'] = random_int(2, 8);
}

// Language switching (EN / HI)
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'hi'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$CURRENT_LANG = $_SESSION['lang'] ?? 'en';

function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . h($_SESSION['csrf_token']) . '">';
}

function verify_csrf(?string $token): bool {
    return is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
