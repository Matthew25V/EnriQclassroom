<?php
/**
 * Quiz Attempt & Grading Records Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class QuizAttempt
{
    public static function create(int $userId, int $quizId): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO quiz_attempts (user_id, quiz_id, score, total_points, percentage, status, started_at)
            VALUES (:user_id, :quiz_id, 0, 0, 0.00, 'in_progress', NOW())
        ");
        $stmt->execute([
            'user_id' => $userId,
            'quiz_id' => $quizId
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function saveAnswer(int $attemptId, int $questionId, ?string $submittedAnswer, bool $isCorrect, int $awardedPoints): void
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO quiz_answers (attempt_id, question_id, submitted_answer, is_correct, awarded_points)
            VALUES (:attempt_id, :question_id, :answer, :is_correct, :points)
        ");
        $stmt->execute([
            'attempt_id'  => $attemptId,
            'question_id' => $questionId,
            'answer'      => $submittedAnswer,
            'is_correct'  => $isCorrect ? 1 : 0,
            'points'      => $awardedPoints
        ]);
    }

    public static function complete(int $attemptId, int $score, int $totalPoints, float $percentage): void
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            UPDATE quiz_attempts
            SET score = :score,
                total_points = :total_points,
                percentage = :percentage,
                status = 'completed',
                completed_at = NOW()
            WHERE attempt_id = :attempt_id
        ");
        $stmt->execute([
            'score'        => $score,
            'total_points' => $totalPoints,
            'percentage'   => $percentage,
            'attempt_id'   => $attemptId
        ]);
    }

    public static function findById(int $attemptId): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT a.*, q.title AS quiz_title, q.description AS quiz_description,
                   q.passing_score, q.category_id, q.module_id,
                   c.category_name, u.full_name AS student_name, u.email AS student_email,
                   m.title AS module_title
            FROM quiz_attempts a
            JOIN quizzes q ON a.quiz_id = q.quiz_id
            JOIN learning_categories c ON q.category_id = c.category_id
            JOIN users u ON a.user_id = u.user_id
            LEFT JOIN learning_modules m ON q.module_id = m.module_id
            WHERE a.attempt_id = :id
        ");
        $stmt->execute(['id' => $attemptId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getAnswers(int $attemptId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT ans.*, q.question_text, q.question_type, q.options_json, q.correct_answer, q.explanation, q.points AS max_points
            FROM quiz_answers ans
            JOIN quiz_questions q ON ans.question_id = q.question_id
            WHERE ans.attempt_id = :id
            ORDER BY q.display_order ASC, q.question_id ASC
        ");
        $stmt->execute(['id' => $attemptId]);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row['options'] = !empty($row['options_json']) ? json_decode($row['options_json'], true) : [];
        }

        return $rows;
    }

    public static function getByUserId(int $userId, int $limit = 20): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT a.*, q.title AS quiz_title, q.passing_score, c.category_name
            FROM quiz_attempts a
            JOIN quizzes q ON a.quiz_id = q.quiz_id
            JOIN learning_categories c ON q.category_id = c.category_id
            WHERE a.user_id = :user_id AND a.status = 'completed'
            ORDER BY a.completed_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getRecentAttempts(int $limit = 20): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT a.*, q.title AS quiz_title, q.passing_score, c.category_name, u.full_name, u.email
            FROM quiz_attempts a
            JOIN quizzes q ON a.quiz_id = q.quiz_id
            JOIN learning_categories c ON q.category_id = c.category_id
            JOIN users u ON a.user_id = u.user_id
            WHERE a.status = 'completed'
            ORDER BY a.completed_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getTopicPerformance(int $userId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT c.category_id, c.category_name,
                   COUNT(a.attempt_id) AS total_attempts,
                   AVG(a.percentage) AS avg_score,
                   MAX(a.percentage) AS high_score
            FROM quiz_attempts a
            JOIN quizzes q ON a.quiz_id = q.quiz_id
            JOIN learning_categories c ON q.category_id = c.category_id
            WHERE a.user_id = :user_id AND a.status = 'completed'
            GROUP BY c.category_id
            ORDER BY avg_score ASC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function countAllCompleted(): int
    {
        $pdo = Database::pdo();
        return (int)$pdo->query("SELECT COUNT(*) FROM quiz_attempts WHERE status = 'completed'")->fetchColumn();
    }
}

