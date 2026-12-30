<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;
use Argal\Env;

$dbName = Env::get('DB_DATABASE', 'argal_corporate');
if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
    fwrite(STDERR, "Invalid DB_DATABASE name.\n");
    exit(1);
}

$serverPdo = Database::serverConnection();
$serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "Database ready: {$dbName}\n";

$pdo = Database::connection();

// Ensure migration tracker exists before querying it
$pdo->exec(
    "CREATE TABLE IF NOT EXISTS schema_migrations (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(191) NOT NULL UNIQUE,
        applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

$applied = $pdo->query("SELECT migration FROM schema_migrations")->fetchAll(PDO::FETCH_COLUMN);
$files = glob(__DIR__ . '/migrations/*.sql') ?: [];
sort($files);

$ran = 0;
foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $applied, true)) {
        echo "Skip (already applied): {$name}\n";
        continue;
    }

    $sql = file_get_contents($file);
    if ($sql === false) {
        fwrite(STDERR, "Failed to read migration: {$name}\n");
        exit(1);
    }

    // Remove line comments and split statements safely
    $cleanLines = [];
    foreach (preg_split('/\r?\n/', $sql) ?: [] as $line) {
        if (str_starts_with(trim($line), '--')) {
            continue;
        }
        $cleanLines[] = $line;
    }
    $statements = array_filter(array_map('trim', explode(';', implode("\n", $cleanLines))));

    foreach ($statements as $stmt) {
        $pdo->exec($stmt);
    }

    $ins = $pdo->prepare("INSERT INTO schema_migrations (migration) VALUES (:m)");
    $ins->execute([':m' => $name]);
    echo "Applied: {$name} (" . count($statements) . " statements)\n";
    $ran++;
}

echo $ran > 0 ? "Migrations complete ({$ran} applied).\n" : "Database already up to date.\n";
