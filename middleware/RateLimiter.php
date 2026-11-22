<?php
/**
 * Database-Backed Atomic Rate Limiter
 * Enforces request frequency limits across endpoints
 */

declare(strict_types=1);

namespace EnriKlassroom\Middleware;

use EnriKlassroom\Config\Database;
use EnriKlassroom\Core\Response;
use PDO;
use Exception;

class RateLimiter
{
    /**
     * Get real client IP without trusting arbitrary spoofed proxy headers
     */
    public static function getClientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * Check if client exceeds rate limit for a specific endpoint
     *
     * @param string $endpoint Identifier for the action (e.g. 'login', 'contact')
     * @param int|null $maxAttempts Max attempts allowed in window
     * @param int|null $windowSeconds Window duration in seconds
     * @return bool True if permitted, False if rate limited
     */
    public static function check(string $endpoint, ?int $maxAttempts = null, ?int $windowSeconds = null): bool
    {
        $config = require dirname(__DIR__) . '/config/app.php';
        $rules = $config['rate_limits'][$endpoint] ?? ['max_attempts' => 30, 'window' => 60];

        $maxAttempts = $maxAttempts ?? $rules['max_attempts'];
        $windowSeconds = $windowSeconds ?? $rules['window'];

        $ip = self::getClientIp();
        $now = time();
        $windowStart = $now - ($now % $windowSeconds);

        try {
            $pdo = Database::pdo();

            // Periodic cleanup of expired rate limits (1 in 50 requests chance)
            if (random_int(1, 50) === 1) {
                $cutoff = $now - 86400; // Older than 24 hours
                $cleanupStmt = $pdo->prepare("DELETE FROM rate_limits WHERE window_start < :cutoff");
                $cleanupStmt->execute(['cutoff' => $cutoff]);
            }

            // Atomic upsert with PDO
            $stmt = $pdo->prepare("
                INSERT INTO rate_limits (ip_address, endpoint, request_count, window_start, created_at)
                VALUES (:ip, :endpoint, 1, :window_start, NOW())
                ON DUPLICATE KEY UPDATE request_count = request_count + 1
            ");
            $stmt->execute([
                'ip'           => $ip,
                'endpoint'     => $endpoint,
                'window_start' => $windowStart
            ]);

            // Query current count
            $queryStmt = $pdo->prepare("
                SELECT request_count FROM rate_limits
                WHERE ip_address = :ip AND endpoint = :endpoint AND window_start = :window_start
            ");
            $queryStmt->execute([
                'ip'           => $ip,
                'endpoint'     => $endpoint,
                'window_start' => $windowStart
            ]);

            $record = $queryStmt->fetch();
            $count = $record ? (int)$record['request_count'] : 1;

            return $count <= $maxAttempts;

        } catch (Exception $e) {
            // Fail open on DB error so legitimate users aren't locked out, but log the issue
            error_log("[" . date('Y-m-d H:i:s') . "] RateLimiter DB Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/security.log');
            return true;
        }
    }

    /**
     * Enforce rate limit, returning HTTP 429 if exceeded
     */
    public static function enforce(string $endpoint, ?int $maxAttempts = null, ?int $windowSeconds = null): void
    {
        if (!self::check($endpoint, $maxAttempts, $windowSeconds)) {
            Response::abort(429, 'Too Many Requests: You have exceeded the permitted rate limit for this action. Please wait before trying again.');
        }
    }
}

