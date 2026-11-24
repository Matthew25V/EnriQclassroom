<?php
/**
 * Learning Module Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class LearningModule
{
    public static function allPublished(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("
            SELECT m.*, c.category_name, u.full_name AS author_name
            FROM learning_modules m
            JOIN learning_categories c ON m.category_id = c.category_id
            LEFT JOIN users u ON m.created_by_user_id = u.user_id
            WHERE m.publication_status = 'published'
            ORDER BY c.display_order ASC, m.module_id ASC
        ");
        return $stmt->fetchAll();
    }

    public static function recentPublished(int $limit = 4): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT m.module_id, m.category_id, m.title, m.slug, m.description, m.difficulty_level, m.estimated_duration, c.category_name
            FROM learning_modules m
            JOIN learning_categories c ON m.category_id = c.category_id
            WHERE m.publication_status = 'published'
            ORDER BY c.display_order ASC, m.module_id ASC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function allForManagement(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("
            SELECT m.*, c.category_name, u.full_name AS author_name
            FROM learning_modules m
            JOIN learning_categories c ON m.category_id = c.category_id
            LEFT JOIN users u ON m.created_by_user_id = u.user_id
            ORDER BY c.display_order ASC, m.module_id DESC
        ");
        return $stmt->fetchAll();
    }

    public static function filter(?int $categoryId = null, ?string $search = null, ?string $difficulty = null): array
    {
        $pdo = Database::pdo();
        $sql = "
            SELECT m.*, c.category_name, u.full_name AS author_name
            FROM learning_modules m
            JOIN learning_categories c ON m.category_id = c.category_id
            LEFT JOIN users u ON m.created_by_user_id = u.user_id
            WHERE m.publication_status = 'published'
        ";
        $params = [];

        if ($categoryId) {
            $sql .= " AND m.category_id = :cat_id";
            $params['cat_id'] = $categoryId;
        }

        if ($difficulty && in_array($difficulty, ['Beginner', 'Intermediate', 'Advanced'], true)) {
            $sql .= " AND m.difficulty_level = :diff";
            $params['diff'] = $difficulty;
        }

        if ($search && trim($search) !== '') {
            $term = '%' . addcslashes(trim($search), '%_\\') . '%';
            $sql .= " AND (m.title LIKE :search1 ESCAPE '\\\\' OR m.description LIKE :search2 ESCAPE '\\\\' OR m.content LIKE :search3 ESCAPE '\\\\')";
            $params['search1'] = $term;
            $params['search2'] = $term;
            $params['search3'] = $term;
        }

        $sql .= " ORDER BY c.display_order ASC, m.module_id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT m.*, c.category_name, u.full_name AS author_name
            FROM learning_modules m
            JOIN learning_categories c ON m.category_id = c.category_id
            LEFT JOIN users u ON m.created_by_user_id = u.user_id
            WHERE m.module_id = :id
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT m.*, c.category_name, u.full_name AS author_name
            FROM learning_modules m
            JOIN learning_categories c ON m.category_id = c.category_id
            LEFT JOIN users u ON m.created_by_user_id = u.user_id
            WHERE m.slug = :slug
        ");
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO learning_modules (category_id, created_by_user_id, title, slug, description, learning_objectives, content, difficulty_level, estimated_duration, publication_status, created_at, updated_at)
            VALUES (:category_id, :created_by_user_id, :title, :slug, :description, :learning_objectives, :content, :difficulty_level, :estimated_duration, :publication_status, NOW(), NOW())
        ");

        $stmt->execute([
            'category_id'         => (int)$data['category_id'],
            'created_by_user_id'  => $data['created_by_user_id'] ? (int)$data['created_by_user_id'] : null,
            'title'               => trim($data['title']),
            'slug'                => trim($data['slug']),
            'description'         => trim($data['description']),
            'learning_objectives' => trim($data['learning_objectives']),
            'content'             => trim($data['content']),
            'difficulty_level'    => $data['difficulty_level'] ?? 'Beginner',
            'estimated_duration'  => trim($data['estimated_duration'] ?? '15 mins'),
            'publication_status'  => $data['publication_status'] ?? 'published'
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            UPDATE learning_modules
            SET category_id = :category_id,
                title = :title,
                slug = :slug,
                description = :description,
                learning_objectives = :learning_objectives,
                content = :content,
                difficulty_level = :difficulty_level,
                estimated_duration = :estimated_duration,
                publication_status = :publication_status,
                updated_at = NOW()
            WHERE module_id = :id
        ");

        return $stmt->execute([
            'category_id'         => (int)$data['category_id'],
            'title'               => trim($data['title']),
            'slug'                => trim($data['slug']),
            'description'         => trim($data['description']),
            'learning_objectives' => trim($data['learning_objectives']),
            'content'             => trim($data['content']),
            'difficulty_level'    => $data['difficulty_level'] ?? 'Beginner',
            'estimated_duration'  => trim($data['estimated_duration'] ?? '15 mins'),
            'publication_status'  => $data['publication_status'] ?? 'published',
            'id'                  => $id
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("DELETE FROM learning_modules WHERE module_id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function getRelatedQuizzes(int $moduleId, int $categoryId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT * FROM quizzes
            WHERE (module_id = :module_id OR category_id = :category_id)
              AND publication_status = 'published'
            ORDER BY quiz_id ASC
        ");
        $stmt->execute([
            'module_id'   => $moduleId,
            'category_id' => $categoryId
        ]);
        return $stmt->fetchAll();
    }

    public static function getRelatedSheets(int $categoryId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT * FROM learning_sheets
            WHERE category_id = :category_id
              AND publication_status = 'published'
            ORDER BY sheet_id ASC
        ");
        $stmt->execute(['category_id' => $categoryId]);
        return $stmt->fetchAll();
    }

    public static function countAll(): int
    {
        $pdo = Database::pdo();
        return (int)$pdo->query("SELECT COUNT(*) FROM learning_modules WHERE publication_status = 'published'")->fetchColumn();
    }
}

