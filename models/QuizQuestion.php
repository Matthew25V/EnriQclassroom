<?php
/**
 * Quiz Question Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class QuizQuestion
{
    public static function getByQuizId(int $quizId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT * FROM quiz_questions
            WHERE quiz_id = :quiz_id
            ORDER BY display_order ASC, question_id ASC
        ");
        $stmt->execute(['quiz_id' => $quizId]);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            if (!empty($row['options_json'])) {
                $row['options'] = json_decode($row['options_json'], true) ?: [];
            } else {
                $row['options'] = [];
            }
        }

        return $rows;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE question_id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            $row['options'] = !empty($row['options_json']) ? json_decode($row['options_json'], true) : [];
            return $row;
        }
        return null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO quiz_questions (quiz_id, question_text, question_type, options_json, correct_answer, explanation, points, display_order)
            VALUES (:quiz_id, :text, :type, :options, :correct, :explanation, :points, :order)
        ");

        $optionsJson = !empty($data['options']) ? json_encode($data['options'], JSON_UNESCAPED_UNICODE) : null;

        $stmt->execute([
            'quiz_id'     => (int)$data['quiz_id'],
            'text'        => trim($data['question_text']),
            'type'        => $data['question_type'] ?? 'multiple_choice',
            'options'     => $optionsJson,
            'correct'     => trim($data['correct_answer']),
            'explanation' => trim($data['explanation']),
            'points'      => (int)($data['points'] ?? 1),
            'order'       => (int)($data['display_order'] ?? 0)
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            UPDATE quiz_questions
            SET question_text = :text,
                question_type = :type,
                options_json = :options,
                correct_answer = :correct,
                explanation = :explanation,
                points = :points,
                display_order = :order
            WHERE question_id = :id AND quiz_id = :quiz_id
        ");

        $optionsJson = !empty($data['options']) ? json_encode($data['options'], JSON_UNESCAPED_UNICODE) : null;

        return $stmt->execute([
            'text'        => trim($data['question_text']),
            'type'        => $data['question_type'] ?? 'multiple_choice',
            'options'     => $optionsJson,
            'correct'     => trim($data['correct_answer']),
            'explanation' => trim($data['explanation']),
            'points'      => (int)($data['points'] ?? 1),
            'order'       => (int)($data['display_order'] ?? 0),
            'id'          => $id,
            'quiz_id'     => (int)$data['quiz_id']
        ]);
    }

    public static function delete(int $id, ?int $quizId = null): bool
    {
        $pdo = Database::pdo();
        if ($quizId !== null) {
            $stmt = $pdo->prepare("DELETE FROM quiz_questions WHERE question_id = :id AND quiz_id = :quiz_id");
            return $stmt->execute(['id' => $id, 'quiz_id' => $quizId]);
        }
        $stmt = $pdo->prepare("DELETE FROM quiz_questions WHERE question_id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

