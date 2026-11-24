<?php
/**
 * Learning Recommendation Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class LearningRecommendation
{
    public static function create(array $data): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO learning_recommendations (user_id, category_id, module_id, recommendation_text, recommendation_reason, is_completed, created_at)
            VALUES (:user_id, :cat_id, :mod_id, :text, :reason, 0, NOW())
        ");

        $stmt->execute([
            'user_id' => (int)$data['user_id'],
            'cat_id'  => (int)$data['category_id'],
            'mod_id'  => !empty($data['module_id']) ? (int)$data['module_id'] : null,
            'text'    => trim($data['recommendation_text']),
            'reason'  => trim($data['recommendation_reason'])
        ]);

        return (int)$pdo->lastInsertId();
    }

    /**
     * Update an existing pending recommendation for the same user/category/module or create a new one
     */
    public static function upsertPending(array $data): int
    {
        $pdo = Database::pdo();
        $userId = (int)$data['user_id'];
        $categoryId = (int)$data['category_id'];
        $moduleId = !empty($data['module_id']) ? (int)$data['module_id'] : null;

        $findStmt = $pdo->prepare("
            SELECT rec_id
            FROM learning_recommendations
            WHERE user_id = :user_id
              AND category_id = :cat_id
              AND module_id <=> :mod_id
              AND is_completed = 0
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $findStmt->execute([
            'user_id' => $userId,
            'cat_id'  => $categoryId,
            'mod_id'  => $moduleId
        ]);
        $existingId = $findStmt->fetchColumn();

        if ($existingId !== false) {
            $updStmt = $pdo->prepare("
                UPDATE learning_recommendations
                SET recommendation_text = :text,
                    recommendation_reason = :reason,
                    created_at = NOW()
                WHERE rec_id = :rec_id
            ");
            $updStmt->execute([
                'text'   => trim($data['recommendation_text']),
                'reason' => trim($data['recommendation_reason']),
                'rec_id' => (int)$existingId
            ]);
            return (int)$existingId;
        }

        return self::create($data);
    }

    public static function getPendingForUser(int $userId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT r.*, c.category_name, m.title AS module_title, m.slug AS module_slug
            FROM learning_recommendations r
            JOIN learning_categories c ON r.category_id = c.category_id
            LEFT JOIN learning_modules m ON r.module_id = m.module_id
            WHERE r.user_id = :user_id AND r.is_completed = 0
            ORDER BY r.created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function getAllForUser(int $userId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT r.*, c.category_name, m.title AS module_title, m.slug AS module_slug
            FROM learning_recommendations r
            JOIN learning_categories c ON r.category_id = c.category_id
            LEFT JOIN learning_modules m ON r.module_id = m.module_id
            WHERE r.user_id = :user_id
            ORDER BY r.created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Alias for getAllForUser
     */
    public static function getForUser(int $userId): array
    {
        return self::getAllForUser($userId);
    }

    public static function markCompleted(int $recId, int $userId): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            UPDATE learning_recommendations
            SET is_completed = 1
            WHERE rec_id = :rec_id AND user_id = :user_id
        ");
        return $stmt->execute([
            'rec_id'  => $recId,
            'user_id' => $userId
        ]);
    }
}

