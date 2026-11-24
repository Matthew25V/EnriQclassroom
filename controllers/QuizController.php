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
            Session::setFlash('error', 'Security token expired or invalid.');
            Response::redirect('quiz-management.php');
        }

        $validator = Validator::make($_POST)
            ->required('title')
            ->required('category_id')
            ->integer('category_id', 'Category')
            ->required('description')
            ->integer('passing_score', 'Passing Score')
            ->integer('time_limit', 'Time Limit');

        if ($validator->fails()) {
            $firstErr = reset($validator->errors())[0] ?? 'Quiz title, category, and description are required.';
            Session::setFlash('error', $firstErr);
            Response::redirect('quiz-management.php');
        }

        $categoryId = (int)$_POST['category_id'];
        if (LearningCategory::findById($categoryId) === null) {
            Session::setFlash('error', 'Selected curriculum category does not exist.');
            Response::redirect('quiz-management.php');
        }

        $quizId = !empty($_POST['quiz_id']) ? (int)$_POST['quiz_id'] : null;
        $allowedStatuses = ['published', 'draft', 'archived'];
        $pubStatus = (isset($_POST['publication_status']) && in_array($_POST['publication_status'], $allowedStatuses, true))
            ? $_POST['publication_status']
            : 'draft';

        $passingScore = max(10, min(100, (int)($_POST['passing_score'] ?? 70)));
        $timeLimit = max(1, min(180, (int)($_POST['time_limit'] ?? 15)));

        $data = [
            'created_by_user_id' => Auth::id(),
            'category_id'        => $categoryId,
            'module_id'          => !empty($_POST['module_id']) ? (int)$_POST['module_id'] : null,
            'title'              => trim((string)$_POST['title']),
            'description'        => trim((string)$_POST['description']),
            'passing_score'      => $passingScore,
            'time_limit'         => $timeLimit,
            'publication_status' => $pubStatus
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
            Session::setFlash('error', 'Security token expired or invalid.');
            Response::redirect('quiz-management.php');
        }

        $quizId = (int)($_POST['quiz_id'] ?? 0);
        if (!$quizId || Quiz::findById($quizId) === null) {
            Session::setFlash('error', 'Target assessment could not be found.');
            Response::redirect('quiz-management.php');
        }

        $validator = Validator::make($_POST)
            ->required('question_text')
            ->required('correct_answer')
            ->required('explanation')
            ->integer('points', 'Points');

        if ($validator->fails()) {
            Session::setFlash('error', 'Question text, correct answer, and explanation are required.');
            Response::redirect("quiz-management.php?edit_quiz={$quizId}");
        }

        $allowedTypes = ['multiple_choice', 'identification'];
        $type = in_array($_POST['question_type'] ?? '', $allowedTypes, true)
            ? $_POST['question_type']
            : 'multiple_choice';
        $correctAnswer = trim((string)$_POST['correct_answer']);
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
            $uniqueLower = array_unique(array_map(static fn(string $v): string => mb_strtolower($v), $options));
            if (count($uniqueLower) < 2) {
                Session::setFlash('error', 'Multiple choice questions require at least 2 distinct answer choices.');
                Response::redirect("quiz-management.php?edit_quiz={$quizId}");
            }

            $matchesOption = false;
            foreach ($options as $opt) {
                if (strcasecmp($opt, $correctAnswer) === 0) {
                    $matchesOption = true;
                    break;
                }
            }
            if (!$matchesOption) {
                Session::setFlash('error', 'For multiple choice questions, the correct answer key must match one of the provided options.');
                Response::redirect("quiz-management.php?edit_quiz={$quizId}");
            }
        }

        $qId = !empty($_POST['question_id']) ? (int)$_POST['question_id'] : null;

        $data = [
            'quiz_id'        => $quizId,
            'question_text'  => trim((string)$_POST['question_text']),
            'question_type'  => $type,
            'options'        => $options,
            'correct_answer' => $correctAnswer,
            'explanation'    => trim((string)$_POST['explanation']),
            'points'         => max(1, min(100, (int)($_POST['points'] ?? 1))),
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
            Session::setFlash('error', 'Security token expired or invalid.');
            Response::redirect("quiz-management.php?edit_quiz={$quizId}");
        }

        QuizQuestion::delete($questionId, $quizId);
        AuditLog::record(Auth::id(), 'QUESTION_DELETED', 'QUIZ_QUESTION', $questionId, "Deleted question ID {$questionId} from quiz ID {$quizId}");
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
            Session::setFlash('error', 'Security token expired or invalid.');
            Response::redirect('quiz-management.php');
        }

        Quiz::delete($id);
        AuditLog::record(Auth::id(), 'QUIZ_DELETED', 'QUIZ', $id, "Deleted quiz ID: {$id}");

        Session::setFlash('success', 'Assessment removed.');
        Response::redirect('quiz-management.php');
    }
}

