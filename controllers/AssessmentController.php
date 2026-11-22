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

        return [
            'quiz' => $quiz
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
            Session::setFlash('error', 'Grading error: ' . $e->getMessage());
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

        // Students can only view their own attempts; Teachers and Admins can view any
        if (Auth::isStudent() && (int)$attempt['user_id'] !== Auth::id()) {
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

