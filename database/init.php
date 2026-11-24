<?php
/**
 * Database Initialization Script
 * Can be executed via CLI: php database/init.php
 * Or via web if authenticated as admin or during initial setup
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: CLI execution only.');
}

require_once dirname(__DIR__) . '/config/environment.php';

$host = env('DB_HOST', '127.0.0.1');
$port = env('DB_PORT', '3306');
$dbName = env('DB_NAME', 'enriklassroom_db');
$username = env('DB_USERNAME', 'root');
$password = env('DB_PASSWORD', '');
$charset = env('DB_CHARSET', 'utf8mb4');

echo "Initializing EnriKlassroom Database...\n";
echo "Connecting to MySQL server at {$host}:{$port}...\n";

try {
    // First connect without specifying database to create database if not exists
    $dsn = "mysql:host={$host};port={$port};charset={$charset}";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET {$charset} COLLATE {$charset}_unicode_ci;");
    $pdo->exec("USE `{$dbName}`;");
    echo "Database `{$dbName}` is ready.\n";

    // Run schema.sql
    $schemaFile = __DIR__ . '/schema.sql';
    if (file_exists($schemaFile)) {
        echo "Executing schema.sql...\n";
        $schemaSql = file_get_contents($schemaFile);
        $pdo->exec($schemaSql);
        echo "Schema created successfully.\n";
    }

    // Run seed.sql
    $seedFile = __DIR__ . '/seed.sql';
    if (file_exists($seedFile)) {
        echo "Executing seed.sql...\n";
        $seedSql = file_get_contents($seedFile);
        $pdo->exec($seedSql);
        echo "Seed data inserted successfully.\n";
    }

    echo "EnriKlassroom Database setup completed successfully!\n";

} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

