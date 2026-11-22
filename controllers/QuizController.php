<?php
/**
 * Quiz Management Controller
 * Handles quiz authoring, question editing, and publishing for educators
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Validator;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\Quiz;
use EnriKlassroom\Models\QuizQuestion;
use EnriKlassroom\Models\LearningCategory;
use EnriKlassroom\Models\LearningModule;
use EnriKlassroom\Models\AuditLog;
use EnriKlassroom\Middleware\RoleMiddleware;

class QuizController
{
    /**
     * Display Quiz Management Workspace
     */
    public static function index(): array
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        $quizzes = Quiz::allForManagement();
        $categories = LearningCategory::all();
        $modules = LearningModule::allPublished();

        $selectedQuizId = isset($_GET['edit_quiz']) ? (int)$_GET['edit_quiz'] : null;
        $activeQuiz = $selectedQuizId ? Quiz::findWithQuestions($selectedQuizId) : null;

        return [
            'quizzes'     => $quizzes,
            'categories'  => $categories,
            'modules'     => $modules,
            'active_quiz' => $activeQuiz
        ];
    }

    /**
     * Create or Update Quiz
     */
    public static function saveQuiz(): void
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Response::redirect('quiz-management.php');
        }

        $validator = Validator::make($_POST)
            ->required('title')
            ->required('category_id')
            ->required('description');

        if ($validator->fails()) {
            Session::setFlash('error', 'Quiz title, category, and description are required.');
            Response::redirect('quiz-management.php');
        }

        $quizId = !empty($_POST['quiz_id']) ? (int)$_POST['quiz_id'] : null;

        $data = [
            'created_by_user_id' => Auth::id(),
            'category_id'        => (int)$_POST['category_id'],
            'module_id'          => !empty($_POST['module_id']) ? (int)$_POST['module_id'] : null,
            'title'              => trim($_POST['title']),
            'description'        => trim($_POST['description']),
            'passing_score'      => (int)($_POST['passing_score'] ?? 70),
            'time_limit'         => (int)($_POST['time_limit'] ?? 15),
            'publication_status' => $_POST['publication_status'] ?? 'published'
        ];

        if ($quizId) {
            Quiz::update($quizId, $data);
            AuditLog::record(Auth::id(), 'QUIZ_UPDATED', 'QUIZ', $quizId, "Updated quiz: {$data['title']}");
            Session::setFlash('success', 'Assessment configuration updated.');
            Response::redirect("quiz-management.php?edit_quiz={$quizId}");
        } else {
            $newId = Quiz::create($data);
            AuditLog::record(Auth::id(), 'QUIZ_CREATED', 'QUIZ', $newId, "Created new quiz: {$data['title']}");
            Session::setFlash('success', 'New assessment created! Now you can add questions.');
            Response::redirect("quiz-management.php?edit_quiz={$newId}");
        }
    }

    /**
     * Add Question to Quiz
     */
    public static function saveQuestion(): void
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Response::redirect('quiz-management.php');
        }

        $quizId = (int)($_POST['quiz_id'] ?? 0);
        if (!$quizId) {
            Response::redirect('quiz-management.php');
        }

        $validator = Validator::make($_POST)
            ->required('question_text')
            ->required('correct_answer')
            ->required('explanation');

        if ($validator->fails()) {
            Session::setFlash('error', 'Question text, correct answer, and explanation are required.');
            Response::redirect("quiz-management.php?edit_quiz={$quizId}");
        }

        $type = $_POST['question_type'] ?? 'multiple_choice';
        $options = [];

        if ($type === 'multiple_choice') {
            $optRaw = $_POST['options'] ?? [];
            if (is_array($optRaw)) {
                foreach ($optRaw as $o) {
                    $o = trim((string)$o);
                    if ($o !== '') {
                        $options[] = $o;
                    }
                }
            }
            if (count($options) < 2) {
                Session::setFlash('error', 'Multiple choice questions require at least 2 distinct answer choices.');
                Response::redirect("quiz-management.php?edit_quiz={$quizId}");
            }
        }

        $qId = !empty($_POST['question_id']) ? (int)$_POST['question_id'] : null;

        $data = [
            'quiz_id'        => $quizId,
            'question_text'  => trim($_POST['question_text']),
            'question_type'  => $type,
            'options'        => $options,
            'correct_answer' => trim($_POST['correct_answer']),
            'explanation'    => trim($_POST['explanation']),
            'points'         => (int)($_POST['points'] ?? 1),
            'display_order'  => (int)($_POST['display_order'] ?? 0)
        ];

        if ($qId) {
            QuizQuestion::update($qId, $data);
            Session::setFlash('success', 'Question updated.');
        } else {
            QuizQuestion::create($data);
            Session::setFlash('success', 'Question added to assessment.');
        }

        Response::redirect("quiz-management.php?edit_quiz={$quizId}");
    }

    /**
     * Delete Question
     */
    public static function deleteQuestion(int $questionId, int $quizId): void
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Response::redirect("quiz-management.php?edit_quiz={$quizId}");
        }

        QuizQuestion::delete($questionId);
        Session::setFlash('success', 'Question removed.');
        Response::redirect("quiz-management.php?edit_quiz={$quizId}");
    }

    /**
     * Delete Entire Quiz
     */
    public static function deleteQuiz(int $id): void
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Response::redirect('quiz-management.php');
        }

        Quiz::delete($id);
        AuditLog::record(Auth::id(), 'QUIZ_DELETED', 'QUIZ', $id, "Deleted quiz ID: {$id}");

        Session::setFlash('success', 'Assessment removed.');
        Response::redirect('quiz-management.php');
    }
}

