<?php
/**
 * Idempotent Migration Script for ICT Literacy Learning Hub
 * Run via CLI: php database/migrate_ict_hub.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: CLI execution only.');
}

require_once dirname(__DIR__) . '/bootstrap.php';

use EnriKlassroom\Config\Database;

echo "Running ICT Literacy Learning Hub Migration...\n";

try {
    $pdo = Database::pdo();
    $migrationFile = __DIR__ . '/migrations/001_ict_literacy_hub.sql';

    if (!file_exists($migrationFile)) {
        throw new RuntimeException("Migration SQL file not found: {$migrationFile}");
    }

    $sql = file_get_contents($migrationFile);
    if ($sql === false) {
        throw new RuntimeException("Unable to read migration file.");
    }

    // Remove SQL comments and split into individual statements for safe execution
    $lines = preg_split('/\R/', $sql) ?: [];
    $cleanedLines = [];
    foreach ($lines as $line) {
        if (!str_starts_with(ltrim($line), '--')) {
            $cleanedLines[] = $line;
        }
    }
    $cleanSql = implode("\n", $cleanedLines);
    $statements = array_filter(array_map('trim', explode(';', $cleanSql)));

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }

    $expectedTables = [
        'ict_module_progress',
        'ict_diagnostic_attempts',
        'ict_activity_submissions',
        'ict_assessment_attempts',
    ];

    $existing = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($expectedTables as $table) {
        if (!in_array($table, $existing, true)) {
            throw new RuntimeException("Verification failed: table '{$table}' was not created.");
        }
        echo "  [OK] Table verified: {$table}\n";
    }

    echo "ICT Literacy Learning Hub migration completed successfully.\n";
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "Migration Error: " . $e->getMessage() . "\n");
    exit(1);
}
