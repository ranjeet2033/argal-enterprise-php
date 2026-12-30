<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;
use Argal\Env;

$backupDir = __DIR__ . '/backups';
if (!is_dir($backupDir) && !mkdir($backupDir, 0770, true) && !is_dir($backupDir)) {
    fwrite(STDERR, "Failed to create backup directory: {$backupDir}\n");
    exit(1);
}

$dbName = Env::get('DB_DATABASE', 'argal_corporate');
$timestamp = gmdate('Ymd_His');
$outFile = "{$backupDir}/{$dbName}_{$timestamp}.sql";

$pdo = Database::connection();
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

$dump = "-- Argal Database Backup\n";
$dump .= "-- Database: {$dbName}\n";
$dump .= "-- Generated (UTC): " . gmdate('c') . "\n\n";
$dump .= "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n";

foreach ($tables as $table) {
    $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch();
    $dump .= "DROP TABLE IF EXISTS `{$table}`;\n";
    $dump .= $createRow['Create Table'] . ";\n\n";

    $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll();
    foreach ($rows as $row) {
        $cols = array_map(fn($c) => "`{$c}`", array_keys($row));
        $vals = array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row));
        $dump .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
    }
    $dump .= "\n";
}
$dump .= "SET FOREIGN_KEY_CHECKS = 1;\n";

file_put_contents($outFile, $dump, LOCK_EX);
echo "Backup created: {$outFile} (" . strlen($dump) . " bytes)\n";
