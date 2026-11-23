<?php
/**
 * ICT Literacy Learning Hub Progress & Assessment Persistence Model
 * All queries strictly parameterized via PDO and scoped by user_id.
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class IctHubProgress
{
    /**
     * Get all module progress rows for a specific user, keyed by module_key
     */
    public static function getAllForUser(int $userId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT *
            FROM ict_module_progress
            WHERE user_id = :user_id
            ORDER BY progress_id ASC
        ");
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll();

        $keyed = [];
        foreach ($rows as $row) {
            $keyed[$row['module_key']] = self::decodeProgressRow($row);
        }
        return $keyed;
    }

    /**
     * Get progress row for a specific user and module
     */
    public static function getForUserAndModule(int $userId, string $moduleKey): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT *
            FROM ict_module_progress
            WHERE user_id = :user_id AND module_key = :module_key
            LIMIT 1
        ");
        $stmt->execute([
            'user_id'    => $userId,
            'module_key' => $moduleKey,
        ]);
        $row = $stmt->fetch();
        return $row ? self::decodeProgressRow($row) : null;
    }

    /**
     * Mark a module as started (if not already started/completed) and return its row
     */
    public static function ensureStarted(int $userId, string $moduleKey): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO ict_module_progress (
                user_id, module_key, status, lessons_completed_json, activity_state_json, started_at, updated_at
            ) VALUES (
                :user_id, :module_key, 'in_progress', '[]', '{}', NOW(), NOW()
            )
            ON DUPLICATE KEY UPDATE
                status = IF(status = 'not_started', 'in_progress', status),
                started_at = COALESCE(started_at, NOW()),
                updated_at = NOW()
        ");
        $stmt->execute([
            'user_id'    => $userId,
            'module_key' => $moduleKey,
        ]);

        return self::getForUserAndModule($userId, $moduleKey) ?? [];
    }

    /**
     * Persist updated fields on a user's module progress record
     */
    public static function saveProgress(int $userId, string $moduleKey, array $fields): void
    {
        self::ensureStarted($userId, $moduleKey);
        $current = self::getForUserAndModule($userId, $moduleKey) ?? [];

        $status = $fields['status'] ?? ($current['status'] ?? 'in_progress');
        $diagCompleted = array_key_exists('diagnostic_completed', $fields)
            ? (int)(bool)$fields['diagnostic_completed']
            : (int)($current['diagnostic_completed'] ?? 0);
        $diagScore = array_key_exists('diagnostic_score', $fields)
            ? (int)$fields['diagnostic_score']
            : (int)($current['diagnostic_score'] ?? 0);
        $diagTotal = array_key_exists('diagnostic_total', $fields)
            ? (int)$fields['diagnostic_total']
            : (int)($current['diagnostic_total'] ?? 0);

        $lessonsList = array_key_exists('lessons_completed', $fields)
            ? array_values(array_unique($fields['lessons_completed']))
            : ($current['lessons_completed'] ?? []);
        $lessonsJson = json_encode($lessonsList, JSON_UNESCAPED_UNICODE);

        $actCompleted = array_key_exists('activity_completed', $fields)
            ? (int)(bool)$fields['activity_completed']
            : (int)($current['activity_completed'] ?? 0);
        $actScore = array_key_exists('activity_score', $fields)
            ? (int)$fields['activity_score']
            : (int)($current['activity_score'] ?? 0);
        $actState = array_key_exists('activity_state', $fields)
            ? $fields['activity_state']
            : ($current['activity_state'] ?? []);
        $actStateJson = json_encode($actState, JSON_UNESCAPED_UNICODE);

        $assessPassed = array_key_exists('assessment_passed', $fields)
            ? (int)(bool)$fields['assessment_passed']
            : (int)($current['assessment_passed'] ?? 0);
        $bestScore = array_key_exists('best_assessment_score', $fields)
            ? (float)$fields['best_assessment_score']
            : (float)($current['best_assessment_score'] ?? 0.0);

        $setCompletedNow = ($status === 'completed' && empty($current['completed_at'])) ? 1 : 0;

        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            UPDATE ict_module_progress
            SET status = :status,
                diagnostic_completed = :diag_completed,
                diagnostic_score = :diag_score,
                diagnostic_total = :diag_total,
                lessons_completed_json = :lessons_json,
                activity_completed = :act_completed,
                activity_score = :act_score,
                activity_state_json = :act_state_json,
                assessment_passed = :assess_passed,
                best_assessment_score = :best_score,
                completed_at = IF(:set_completed_now = 1, NOW(), completed_at),
                updated_at = NOW()
            WHERE user_id = :user_id AND module_key = :module_key
        ");
        $stmt->execute([
            'status'            => $status,
            'diag_completed'    => $diagCompleted,
            'diag_score'        => $diagScore,
            'diag_total'        => $diagTotal,
            'lessons_json'      => $lessonsJson,
            'act_completed'     => $actCompleted,
            'act_score'         => $actScore,
            'act_state_json'    => $actStateJson,
            'assess_passed'     => $assessPassed,
            'best_score'        => $bestScore,
            'set_completed_now' => $setCompletedNow,
            'user_id'           => $userId,
            'module_key'        => $moduleKey,
        ]);
    }

    /**
     * Record a diagnostic knowledge check attempt
     */
    public static function recordDiagnostic(
        int $userId,
        string $moduleKey,
        string $familiarityLevel,
        int $score,
        int $totalQuestions,
        float $percentage,
        array $gradedAnswers
    ): int {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO ict_diagnostic_attempts (
                user_id, module_key, familiarity_level, score, total_questions, percentage, answers_json, completed_at
            ) VALUES (
                :user_id, :module_key, :level, :score, :total, :pct, :answers_json, NOW()
            )
        ");
        $stmt->execute([
            'user_id'      => $userId,
            'module_key'   => $moduleKey,
            'level'        => $familiarityLevel,
            'score'        => $score,
            'total'        => $totalQuestions,
            'pct'          => $percentage,
            'answers_json' => json_encode($gradedAnswers, JSON_UNESCAPED_UNICODE),
        ]);
        return (int)$pdo->lastInsertId();
    }

    /**
     * Get the user's most recent diagnostic result for a module
     */
    public static function getLatestDiagnostic(int $userId, string $moduleKey): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT *
            FROM ict_diagnostic_attempts
            WHERE user_id = :user_id AND module_key = :module_key
            ORDER BY diagnostic_id DESC
            LIMIT 1
        ");
        $stmt->execute([
            'user_id'    => $userId,
            'module_key' => $moduleKey,
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['answers'] = !empty($row['answers_json']) ? (json_decode($row['answers_json'], true) ?: []) : [];
        return $row;
    }

    /**
     * Record a hands-on activity submission
     */
    public static function recordActivity(
        int $userId,
        string $moduleKey,
        int $tasksCompleted,
        int $totalTasks,
        float $scorePct,
        array $submissionData,
        bool $isCompleted
    ): int {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO ict_activity_submissions (
                user_id, module_key, tasks_completed, total_tasks, score_percentage, submission_json, is_completed, completed_at
            ) VALUES (
                :user_id, :module_key, :tasks_done, :total_tasks, :score_pct, :submission_json, :is_completed, NOW()
            )
        ");
        $stmt->execute([
            'user_id'         => $userId,
            'module_key'      => $moduleKey,
            'tasks_done'      => $tasksCompleted,
            'total_tasks'     => $totalTasks,
            'score_pct'       => $scorePct,
            'submission_json' => json_encode($submissionData, JSON_UNESCAPED_UNICODE),
            'is_completed'    => $isCompleted ? 1 : 0,
        ]);
        return (int)$pdo->lastInsertId();
    }

    /**
     * Get the user's most recent activity submission for a module
     */
    public static function getLatestActivity(int $userId, string $moduleKey): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT *
            FROM ict_activity_submissions
            WHERE user_id = :user_id AND module_key = :module_key
            ORDER BY submission_id DESC
            LIMIT 1
        ");
        $stmt->execute([
            'user_id'    => $userId,
            'module_key' => $moduleKey,
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['submission'] = !empty($row['submission_json']) ? (json_decode($row['submission_json'], true) ?: []) : [];
        return $row;
    }

    /**
     * Record a graded module assessment attempt
     */
    public static function recordAssessment(
        int $userId,
        string $moduleKey,
        int $score,
        int $totalQuestions,
        float $percentage,
        int $passingScore,
        string $status,
        array $gradedAnswers
    ): int {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO ict_assessment_attempts (
                user_id, module_key, score, total_questions, percentage, passing_score, status, answers_json, completed_at
            ) VALUES (
                :user_id, :module_key, :score, :total, :pct, :passing, :status, :answers_json, NOW()
            )
        ");
        $stmt->execute([
            'user_id'      => $userId,
            'module_key'   => $moduleKey,
            'score'        => $score,
            'total'        => $totalQuestions,
            'pct'          => $percentage,
            'passing'      => $passingScore,
            'status'       => $status,
            'answers_json' => json_encode($gradedAnswers, JSON_UNESCAPED_UNICODE),
        ]);
        return (int)$pdo->lastInsertId();
    }

    /**
     * Get the user's most recent module assessment attempt
     */
    public static function getLatestAssessment(int $userId, string $moduleKey): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT *
            FROM ict_assessment_attempts
            WHERE user_id = :user_id AND module_key = :module_key
            ORDER BY attempt_id DESC
            LIMIT 1
        ");
        $stmt->execute([
            'user_id'    => $userId,
            'module_key' => $moduleKey,
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['answers'] = !empty($row['answers_json']) ? (json_decode($row['answers_json'], true) ?: []) : [];
        return $row;
    }

    /**
     * Get assessment attempt history for a user & module
     */
    public static function getAssessmentHistory(int $userId, string $moduleKey, int $limit = 5): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT attempt_id, score, total_questions, percentage, passing_score, status, completed_at
            FROM ict_assessment_attempts
            WHERE user_id = :user_id AND module_key = :module_key
            ORDER BY attempt_id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':module_key', $moduleKey, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get assessment summary stats keyed by module_key for a user
     */
    public static function getAssessmentStatsForUser(int $userId): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT module_key,
                   COUNT(*) AS attempt_count,
                   MAX(percentage) AS best_percentage
            FROM ict_assessment_attempts
            WHERE user_id = :user_id
            GROUP BY module_key
        ");
        $stmt->execute(['user_id' => $userId]);
        $stats = [];
        foreach ($stmt->fetchAll() as $row) {
            $stats[$row['module_key']] = [
                'attempt_count'   => (int)$row['attempt_count'],
                'best_percentage' => (float)$row['best_percentage'],
            ];
        }
        return $stats;
    }

    /**
     * Look up an assessment attempt strictly by ID (caller verifies user_id ownership)
     */
    public static function findAssessmentById(int $attemptId): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("SELECT * FROM ict_assessment_attempts WHERE attempt_id = :id LIMIT 1");
        $stmt->execute(['id' => $attemptId]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['answers'] = !empty($row['answers_json']) ? (json_decode($row['answers_json'], true) ?: []) : [];
        return $row;
    }

    private static function decodeProgressRow(array $row): array
    {
        $row['lessons_completed'] = !empty($row['lessons_completed_json'])
            ? (json_decode($row['lessons_completed_json'], true) ?: [])
            : [];
        $row['activity_state'] = !empty($row['activity_state_json'])
            ? (json_decode($row['activity_state_json'], true) ?: [])
            : [];
        return $row;
    }
}
