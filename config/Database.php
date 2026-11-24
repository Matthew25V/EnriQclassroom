<?php
/**
 * Database Singleton for EnriKlassroom
 * Provides centralized, secure PDO connection
 */

declare(strict_types=1);

namespace EnriKlassroom\Config;

use PDO;
use PDOException;
use RuntimeException;

require_once __DIR__ . '/environment.php';

class Database
{
    private static ?Database $instance = null;
    private ?PDO $connection = null;

    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct()
    {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $dbName = env('DB_NAME', 'enriklassroom_db');
        $username = env('DB_USERNAME', 'root');
        $password = env('DB_PASSWORD', '');
        $charset = env('DB_CHARSET', 'utf8mb4');
        $appEnv = env('APP_ENV', 'development');
        $debug = env('APP_DEBUG', false);

        $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 5,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE {$charset}_unicode_ci"
        ];

        try {
            $this->connection = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            $errorMsg = "Database Connection Failed: ";
            if ($debug === true && $appEnv === 'development') {
                $errorMsg .= $e->getMessage();
            } else {
                $errorMsg .= "Please contact the system administrator or verify MySQL service is running.";
            }

            // Log error
            error_log("[" . date('Y-m-d H:i:s') . "] PDO Connection Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/database.log');

            throw new RuntimeException($errorMsg, (int)$e->getCode(), $e);
        }
    }

    /**
     * Prevent cloning
     */
    private function __clone()
    {
    }

    /**
     * Prevent unserializing
     */
    public function __wakeup()
    {
        throw new RuntimeException("Cannot unserialize Database singleton");
    }

    /**
     * Get singleton Database instance
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get underlying PDO connection
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Static helper to get PDO connection directly
     */
    public static function pdo(): PDO
    {
        return self::getInstance()->getConnection();
    }
}

