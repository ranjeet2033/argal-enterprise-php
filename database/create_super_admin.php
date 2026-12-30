<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

$email = strtolower(trim((string) ($argv[1] ?? getenv('ADMIN_EMAIL') ?: '')));
$password = (string) ($argv[2] ?? getenv('ADMIN_PASSWORD') ?: '');
$fullName = trim((string) ($argv[3] ?? 'Argal Super Admin'));

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php database/create_super_admin.php <email> <strong-password> [full-name]\n");
    exit(1);
}
if (strlen($password) < 12) {
    fwrite(STDERR, "Password must be at least 12 characters long.\n");
    exit(1);
}

$pdo = Database::connection();
$roleId = (int) $pdo->query("SELECT id FROM roles WHERE slug = 'super_admin'")->fetchColumn();
if ($roleId <= 0) {
    fwrite(STDERR, "super_admin role missing. Run database/migrate.php first.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
$stmt = $pdo->prepare(
    "INSERT INTO users (role_id, email, full_name, password_hash, status)
     VALUES (:rid, :email, :name, :hash, 'active')
     ON DUPLICATE KEY UPDATE role_id = VALUES(role_id), password_hash = VALUES(password_hash), status = 'active'"
);
$stmt->execute([':rid' => $roleId, ':email' => $email, ':name' => $fullName, ':hash' => $hash]);

echo "Super Admin configured securely: {$email}\n";
