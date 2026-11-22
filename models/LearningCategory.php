<?php
/**
 * Learning Category Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class LearningCategory
{
    public static function all(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("SELECT * FROM learning_categories ORDER BY display_order ASC, category_id ASC");
        return $stmt->fetchAll();
    }

    public static function allWithCounts(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("
            SELECT c.*, 
                   COUNT(DISTINCT m.module_id) AS module_count,
                   COUNT(DISTINCT q.quiz_id) AS quiz_count,
                   COUNT(DISTINCT s.sheet_id) AS sheet_count
            FROM learning_categories c
            LEFT JOIN learning_modules m ON c.category_id = m.category_id AND m.publication_status = 'published'
            LEFT JOIN quizzes q ON c.category_id = q.category_id AND q.publication_status = 'published'
            LEFT JOIN learning_sheets s ON c.category_id = s.category_id AND s.publication_status = 'published'
            GROUP BY c.category_id
            ORDER BY c.display_order ASC, c.category_id ASC
        ");
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("SELECT * FROM learning_categories WHERE category_id = :id");
        $stmt->execute(['id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }
}

