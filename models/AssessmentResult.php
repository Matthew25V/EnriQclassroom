<?php
/**
 * Assessment Result Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class AssessmentResult
{
    public static function record(array $data): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO assessment_results (attempt_id, user_id, quiz_id, score, total_questions, percentage, status, completed_at)
            VALUES (:attempt_id, :user_id, :quiz_id, :score, :total_questions, :percentage, :status, NOW())
        ");

        $stmt->execute([
            'attempt_id'      => (int)$data['attempt_id'],
            'user_id'         => (int)$data['user_id'],
            'quiz_id'         => (int)$data['quiz_id'],
            'score'           => (int)$data['score'],
            'total_questions' => (int)$data['total_questions'],
            'percentage'      => (float)$data['percentage'],
            'status'          => $data['status'] // 'passed' or 'failed'
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function getStatsForUser(int $userId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) AS total_assessments,
                SUM(CASE WHEN status = 'passed' THEN 1 ELSE 0 END) AS passed_count,
                AVG(percentage) AS average_score
            FROM assessment_results
            WHERE user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return [
            'total'   => (int)($row['total_assessments'] ?? 0),
            'passed'  => (int)($row['passed_count'] ?? 0),
            'average' => round((float)($row['average_score'] ?? 0), 1)
        ];
    }
}

