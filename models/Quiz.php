<?php
/**
 * Quiz Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class Quiz
{
    public static function allPublished(?int $categoryId = null): array
    {
        $pdo = Database::pdo();
        $sql = "
            SELECT q.*, c.category_name, m.title AS module_title, u.full_name AS creator_name,
                   COALESCE(qq.question_count, 0) AS question_count,
                   COALESCE(qq.total_points, 0) AS total_points
            FROM quizzes q
            JOIN learning_categories c ON q.category_id = c.category_id
            LEFT JOIN learning_modules m ON q.module_id = m.module_id
            LEFT JOIN users u ON q.created_by_user_id = u.user_id
            LEFT JOIN (
                SELECT quiz_id, COUNT(*) AS question_count, COALESCE(SUM(points), 0) AS total_points
                FROM quiz_questions
                GROUP BY quiz_id
            ) qq ON q.quiz_id = qq.quiz_id
            WHERE q.publication_status = 'published'
        ";
        $params = [];

        if ($categoryId) {
            $sql .= " AND q.category_id = :cat_id";
            $params['cat_id'] = $categoryId;
        }

        $sql .= " ORDER BY c.display_order ASC, q.quiz_id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function allForManagement(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("
            SELECT q.*, c.category_name, m.title AS module_title, u.full_name AS creator_name,
                   COALESCE(qq.question_count, 0) AS question_count,
                   COALESCE(qq.total_points, 0) AS total_points,
                   COALESCE(qa.attempt_count, 0) AS attempt_count
            FROM quizzes q
            JOIN learning_categories c ON q.category_id = c.category_id
            LEFT JOIN learning_modules m ON q.module_id = m.module_id
            LEFT JOIN users u ON q.created_by_user_id = u.user_id
            LEFT JOIN (
                SELECT quiz_id, COUNT(*) AS question_count, COALESCE(SUM(points), 0) AS total_points
                FROM quiz_questions
                GROUP BY quiz_id
            ) qq ON q.quiz_id = qq.quiz_id
            LEFT JOIN (
                SELECT quiz_id, COUNT(*) AS attempt_count
                FROM quiz_attempts
                GROUP BY quiz_id
            ) qa ON q.quiz_id = qa.quiz_id
            ORDER BY q.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT q.*, c.category_name, m.title AS module_title, u.full_name AS creator_name,
                   (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.quiz_id) AS question_count,
                   (SELECT COALESCE(SUM(points), 0) FROM quiz_questions WHERE quiz_id = q.quiz_id) AS total_points
            FROM quizzes q
            JOIN learning_categories c ON q.category_id = c.category_id
            LEFT JOIN learning_modules m ON q.module_id = m.module_id
            LEFT JOIN users u ON q.created_by_user_id = u.user_id
            WHERE q.quiz_id = :id
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findWithQuestions(int $id): ?array
    {
        $quiz = self::findById($id);
        if (!$quiz) {
            return null;
        }

        $quiz['questions'] = QuizQuestion::getByQuizId($id);
        return $quiz;
    }

    public static function create(array $data): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO quizzes (created_by_user_id, category_id, module_id, title, description, passing_score, time_limit, publication_status, created_at, updated_at)
            VALUES (:user_id, :cat_id, :mod_id, :title, :description, :passing_score, :time_limit, :status, NOW(), NOW())
        ");

        $stmt->execute([
            'user_id'       => $data['created_by_user_id'] ? (int)$data['created_by_user_id'] : null,
            'cat_id'        => (int)$data['category_id'],
            'mod_id'        => !empty($data['module_id']) ? (int)$data['module_id'] : null,
            'title'         => trim($data['title']),
            'description'   => trim($data['description']),
            'passing_score' => (int)($data['passing_score'] ?? 70),
            'time_limit'    => (int)($data['time_limit'] ?? 15),
            'status'        => $data['publication_status'] ?? 'published'
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            UPDATE quizzes
            SET category_id = :cat_id,
                module_id = :mod_id,
                title = :title,
                description = :description,
                passing_score = :passing_score,
                time_limit = :time_limit,
                publication_status = :status,
                updated_at = NOW()
            WHERE quiz_id = :id
        ");

        return $stmt->execute([
            'cat_id'        => (int)$data['category_id'],
            'mod_id'        => !empty($data['module_id']) ? (int)$data['module_id'] : null,
            'title'         => trim($data['title']),
            'description'   => trim($data['description']),
            'passing_score' => (int)($data['passing_score'] ?? 70),
            'time_limit'    => (int)($data['time_limit'] ?? 15),
            'status'        => $data['publication_status'] ?? 'published',
            'id'            => $id
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("DELETE FROM quizzes WHERE quiz_id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function countAll(): int
    {
        $pdo = Database::pdo();
        return (int)$pdo->query("SELECT COUNT(*) FROM quizzes WHERE publication_status = 'published'")->fetchColumn();
    }
}

