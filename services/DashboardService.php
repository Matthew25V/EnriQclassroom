<?php
/**
 * Dashboard Analytics & Metrics Aggregation Service
 * Generates live, verified database-driven dashboard statistics
 */

declare(strict_types=1);

namespace EnriKlassroom\Services;

require_once dirname(__DIR__) . '/models/IctHubProgress.php';
require_once __DIR__ . '/IctHubCurriculum.php';
require_once __DIR__ . '/IctHubService.php';

use EnriKlassroom\Config\Database;
use EnriKlassroom\Models\User;
use EnriKlassroom\Models\LearningModule;
use EnriKlassroom\Models\LearningSheet;
use EnriKlassroom\Models\Quiz;
use EnriKlassroom\Models\QuizAttempt;
use EnriKlassroom\Models\AssessmentResult;
use EnriKlassroom\Models\LearningRecommendation;
use EnriKlassroom\Models\AuditLog;
use PDO;

class DashboardService
{
    /**
     * Metrics for Student Dashboard
     */
    public static function getStudentData(int $userId): array
    {
        $stats = AssessmentResult::getStatsForUser($userId);
        $recentAttempts = QuizAttempt::getByUserId($userId, 5);
        $pendingRecs = LearningRecommendation::getPendingForUser($userId);
        $modules = LearningModule::allPublished();
        $topicPerformance = QuizAttempt::getTopicPerformance($userId);
        $ictHub = IctHubService::getHubOverview($userId);

        return [
            'total_assessments' => $stats['total'],
            'passed_count'      => $stats['passed'],
            'average_score'     => $stats['average'],
            'pending_recs'      => $pendingRecs,
            'recent_attempts'   => $recentAttempts,
            'modules'           => array_slice($modules, 0, 4),
            'topic_performance' => $topicPerformance,
            'ict_hub'           => $ictHub,
        ];
    }

    /**
     * Metrics for Teacher Dashboard
     */
    public static function getTeacherData(int $teacherUserId): array
    {
        $pdo = Database::pdo();

        $modules = LearningModule::allForManagement();
        $sheets = LearningSheet::allForManagement();
        $quizzes = Quiz::allForManagement();
        $recentAttempts = QuizAttempt::getRecentAttempts(10);

        // Overall assessment pass rate
        $passRateStmt = $pdo->query("
            SELECT 
                COUNT(*) AS total_attempts,
                SUM(CASE WHEN percentage >= 70 THEN 1 ELSE 0 END) AS passed_attempts,
                AVG(percentage) AS avg_percentage
            FROM quiz_attempts
            WHERE status = 'completed'
        ");
        $passRow = $passRateStmt->fetch();

        // Topic performance aggregate
        $topicStmt = $pdo->query("
            SELECT c.category_name, 
                   COUNT(a.attempt_id) AS total_attempts,
                   AVG(a.percentage) AS avg_score,
                   SUM(CASE WHEN a.percentage >= 70 THEN 1 ELSE 0 END) AS passed_count
            FROM learning_categories c
            LEFT JOIN quizzes q ON c.category_id = q.category_id
            LEFT JOIN quiz_attempts a ON q.quiz_id = a.quiz_id AND a.status = 'completed'
            GROUP BY c.category_id
            ORDER BY c.display_order ASC
        ");
        $topicStats = $topicStmt->fetchAll();

        return [
            'total_modules'     => count($modules),
            'total_sheets'      => count($sheets),
            'total_quizzes'     => count($quizzes),
            'total_attempts'    => (int)($passRow['total_attempts'] ?? 0),
            'overall_pass_rate' => $passRow['total_attempts'] > 0 
                ? round(((int)$passRow['passed_attempts'] / (int)$passRow['total_attempts']) * 100, 1) 
                : 0,
            'avg_score'         => round((float)($passRow['avg_percentage'] ?? 0), 1),
            'recent_attempts'   => $recentAttempts,
            'topic_stats'       => $topicStats,
            'modules'           => $modules,
            'sheets'            => $sheets,
            'quizzes'           => $quizzes
        ];
    }

    /**
     * Metrics for Administrator Dashboard
     */
    public static function getAdminData(): array
    {
        $pdo = Database::pdo();

        $userCounts = User::countByRole();
        $totalModules = LearningModule::countAll();
        $totalSheets = LearningSheet::countAll();
        $totalQuizzes = Quiz::countAll();
        $totalAttempts = QuizAttempt::countAllCompleted();

        $users = User::allUsers();
        $modules = LearningModule::allForManagement();
        $recentLogs = AuditLog::recent(25);

        // Rate limiting security events in last 24h
        $rateLimitCutoff = time() - 86400;
        $rateLimitStmt = $pdo->prepare("
            SELECT COUNT(*) AS total_events, COUNT(DISTINCT ip_address) AS unique_ips
            FROM rate_limits
            WHERE window_start >= :cutoff
        ");
        $rateLimitStmt->execute(['cutoff' => $rateLimitCutoff]);
        $rateLimitStats = $rateLimitStmt->fetch();

        // Recent rate limit log sample
        $rateSampleStmt = $pdo->prepare("
            SELECT * FROM rate_limits
            WHERE window_start >= :cutoff
            ORDER BY request_count DESC
            LIMIT 10
        ");
        $rateSampleStmt->execute(['cutoff' => $rateLimitCutoff]);
        $rateLimitSamples = $rateSampleStmt->fetchAll();

        return [
            'users'              => $users,
            'modules'            => $modules,
            'user_counts'        => $userCounts,
            'total_modules'      => $totalModules,
            'total_sheets'       => $totalSheets,
            'total_quizzes'      => $totalQuizzes,
            'total_attempts'     => $totalAttempts,
            'recent_logs'        => $recentLogs,
            'rate_limit_events'  => (int)($rateLimitStats['total_events'] ?? 0),
            'rate_limit_ips'     => (int)($rateLimitStats['unique_ips'] ?? 0),
            'rate_limit_samples' => $rateLimitSamples
        ];
    }
}

