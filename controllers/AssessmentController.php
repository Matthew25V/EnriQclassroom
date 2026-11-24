<?php
/**
 * Assessment Runner and Evaluation Controller
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\Quiz;
use EnriKlassroom\Models\QuizAttempt;
use EnriKlassroom\Models\LearningRecommendation;
use EnriKlassroom\Services\QuizGradingService;
use EnriKlassroom\Middleware\AuthMiddleware;
use EnriKlassroom\Middleware\RateLimiter;
use Exception;

class AssessmentController
{
    /**
     * Prepare Quiz Runner View
     */
    public static function takeQuiz(int $quizId): array
    {
        AuthMiddleware::handle();

        $quiz = Quiz::findWithQuestions($quizId);
        if (!$quiz || $quiz['publication_status'] !== 'published') {
            Response::abort(404, 'The requested assessment is not available.');
        }

        if (empty($quiz['questions'])) {
            Session::setFlash('warning', 'This quiz does not currently have any active questions.');
            Response::redirect('learning-hub.php');
        }

        // Issue a one-time submission nonce to prevent duplicate POST / double-click replays
        Session::start();
        $nonces = Session::get('_quiz_nonces', []);
        if (!is_array($nonces)) {
            $nonces = [];
        }
        $now = time();
        $nonces = array_filter($nonces, static fn($meta) => is_array($meta) && ($now - (int)($meta['ts'] ?? 0)) <= 7200);
        if (count($nonces) >= 20) {
            $nonces = array_slice($nonces, -19, null, true);
        }
        $submitNonce = bin2hex(random_bytes(16));
        $nonces[$submitNonce] = ['quiz_id' => $quizId, 'ts' => $now];
        Session::set('_quiz_nonces', $nonces);

        return [
            'quiz'             => $quiz,
            'submission_nonce' => $submitNonce
        ];
    }

    /**
     * Process Submitted Quiz Answers
     */
    public static function processQuiz(): void
    {
        AuthMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('learning-hub.php');
        }

        // 1. Rate Limit Quiz Submissions
        RateLimiter::enforce('quiz_submit');

        // 2. Validate CSRF Token
        if (!CSRF::validateRequest()) {
            Session::setFlash('error', 'Security session expired. Please retake the quiz.');
            Response::redirect('learning-hub.php');
        }

        $quizId = (int)($_POST['quiz_id'] ?? 0);
        if (!$quizId) {
            Response::redirect('learning-hub.php');
        }

        // 3. Validate & consume one-time submission nonce
        $nonce = is_string($_POST['submission_nonce'] ?? null) ? trim($_POST['submission_nonce']) : '';
        $nonces = Session::get('_quiz_nonces', []);
        $nonceMeta = ($nonce !== '' && is_array($nonces) && isset($nonces[$nonce])) ? $nonces[$nonce] : null;
        if (!is_array($nonceMeta) || (int)($nonceMeta['quiz_id'] ?? 0) !== $quizId) {
            Session::setFlash('error', 'This assessment submission was already processed or has expired. Please start a fresh attempt.');
            Response::redirect('dashboard.php');
        }
        unset($nonces[$nonce]);
        Session::set('_quiz_nonces', $nonces);

        $submittedAnswers = $_POST['answers'] ?? [];
        if (!is_array($submittedAnswers)) {
            $submittedAnswers = [];
        }

        try {
            // Grade using transactional backend service
            $result = QuizGradingService::grade($quizId, Auth::id(), $submittedAnswers);

            Session::setFlash('success', 'Assessment completed and graded automatically!');
            Response::redirect("quiz-review.php?attempt_id={$result['attempt_id']}");

        } catch (Exception $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] Quiz Submission Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/database.log');
            $msg = (env('APP_ENV', 'production') === 'development' && env('APP_DEBUG', false) === true)
                ? 'Grading error: ' . $e->getMessage()
                : 'Assessment grading could not be completed. Please try again.';
            Session::setFlash('error', $msg);
            Response::redirect("take-quiz.php?id={$quizId}");
        }
    }

    /**
     * Review Attempt & Show Detailed Explanations
     */
    public static function review(int $attemptId): array
    {
        AuthMiddleware::handle();

        $attempt = QuizAttempt::findById($attemptId);
        if (!$attempt) {
            Response::abort(404, 'Assessment record could not be found.');
        }

        // Positive RBAC allowlist: only the attempt owner or ICT Teacher / SHS Admin may inspect
        if ((int)$attempt['user_id'] !== Auth::id() && !Auth::hasRole(['ict_teacher', 'shs_admin'])) {
            Response::abort(403, 'You do not have permission to inspect another student\'s assessment attempt.');
        }

        $answers = QuizAttempt::getAnswers($attemptId);
        $recommendations = LearningRecommendation::getPendingForUser((int)$attempt['user_id']);

        return [
            'attempt'         => $attempt,
            'answers'         => $answers,
            'recommendations' => $recommendations
        ];
    }
}

