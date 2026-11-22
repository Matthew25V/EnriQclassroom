<?php
/**
 * Audit Log Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;
use Exception;

class AuditLog
{
    /**
     * Get real client IP address safely
     */
    private static function getClientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * Record an audit log entry
     */
    public static function record(?int $userId, string $action, ?string $entityType = null, ?int $entityId = null, string $description = ''): void
    {
        try {
            $pdo = Database::pdo();
            $ip = self::getClientIp();

            $stmt = $pdo->prepare("
                INSERT INTO audit_logs (user_id, action, entity_type, entity_id, description, ip_address, created_at)
                VALUES (:user_id, :action, :entity_type, :entity_id, :description, :ip, NOW())
            ");
            $stmt->execute([
                'user_id'     => $userId,
                'action'      => $action,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'description' => $description,
                'ip'          => $ip
            ]);
        } catch (Exception $e) {
            // Fail silently to avoid breaking primary workflows, log to file
            error_log("[" . date('Y-m-d H:i:s') . "] AuditLog Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/security.log');
        }
    }

    /**
     * Fetch recent audit logs with user names
     */
    public static function recent(int $limit = 50): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT a.*, u.full_name, u.email, r.role_name
            FROM audit_logs a
            LEFT JOIN users u ON a.user_id = u.user_id
            LEFT JOIN roles r ON u.role_id = r.role_id
            ORDER BY a.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

