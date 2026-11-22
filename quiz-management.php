<?php
/**
 * Quiz & Assessment Authoring Studio
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Validator.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/Quiz.php';
require_once __DIR__ . '/models/QuizQuestion.php';
require_once __DIR__ . '/models/LearningCategory.php';
require_once __DIR__ . '/models/LearningModule.php';
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/controllers/QuizController.php';

use EnriKlassroom\Core\Response;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Controllers\QuizController;
use EnriKlassroom\Middleware\RoleMiddleware;

RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

// Handle save quiz post
if (isset($_POST['action']) && $_POST['action'] === 'save_quiz') {
    QuizController::saveQuiz();
}

// Handle save question post
if (isset($_POST['action']) && $_POST['action'] === 'save_question') {
    QuizController::saveQuestion();
}

// Handle delete question
if (isset($_POST['action']) && $_POST['action'] === 'delete_question') {
    $qId = (int)($_POST['question_id'] ?? 0);
    $quizId = (int)($_POST['quiz_id'] ?? 0);
    QuizController::deleteQuestion($qId, $quizId);
}

// Handle delete quiz
if (isset($_POST['action']) && $_POST['action'] === 'delete_quiz') {
    $quizId = (int)($_POST['quiz_id'] ?? 0);
    QuizController::deleteQuiz($quizId);
}

$data = QuizController::index();
$quizzes = $data['quizzes'];
$categories = $data['categories'];
$modules = $data['modules'];
$activeQuiz = $data['active_quiz'];

$pageTitle = 'Quiz Authoring Studio';
$activePage = 'dashboard';
$layoutMode = 'dashboard';
$dashNav = 'quiz-studio';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Studio Header -->
<div class="dash-page-head">
    <div>
        <span class="badge badge-primary">EDUCATOR AUTHORING STUDIO</span>
        <h1>Assessment &amp; Quiz Management</h1>
        <p>Create and customize automated quizzes, author multiple-choice and identification questions, and configure passing thresholds.</p>
    </div>
    <div class="flex-wrap-gap">
        <a class="btn btn-secondary" href="<?= Response::url('teacher-dashboard.php') ?>">
            &larr; Return to Faculty Dashboard
        </a>
    </div>
</div>

<div class="grid-sidebar-left">
    <!-- Left Column: Quiz List -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Curriculum Quizzes</h3>
            <a class="btn btn-primary btn-sm" href="<?= Response::url('quiz-management.php') ?>">+ New Quiz</a>
        </div>

        <div class="stack-sm" style="max-height: 540px; overflow-y: auto;">
            <?php foreach ($quizzes as $q): ?>
                <?php $isSelected = $activeQuiz && (int)$activeQuiz['quiz_id'] === (int)$q['quiz_id']; ?>
                <div class="inset-box" style="<?= $isSelected ? 'border-color: var(--primary); background-color: var(--primary-light);' : 'background-color: var(--surface);' ?>">
                    <div class="flex-between mb-2">
                        <span class="badge badge-primary"><?= Response::e($q['category_name']) ?></span>
                        <span class="badge badge-<?= $q['publication_status'] === 'published' ? 'success' : 'gray' ?>">
                            <?= Response::e($q['publication_status']) ?>
                        </span>
                    </div>

                    <strong style="font-size: 0.9375rem; display: block; margin-bottom: 0.25rem; color: var(--text-primary);">
                        <?= Response::e($q['title']) ?>
                    </strong>

                    <div class="text-xs text-muted mb-3">
                        <?= (int)$q['question_count'] ?> Questions &bull; <?= (int)$q['attempt_count'] ?> Attempts
                    </div>

                    <div class="flex-wrap-gap" style="gap: 0.5rem;">
                        <a class="btn btn-secondary btn-sm" style="flex: 1;" href="<?= Response::url('quiz-management.php?edit_quiz=' . (int)$q['quiz_id']) ?>">
                            Edit Questions &rarr;
                        </a>
                        <form action="<?= Response::url('quiz-management.php') ?>" method="POST" class="inline-form">
                            <?= CSRF::field() ?>
                            <input type="hidden" name="action" value="delete_quiz">
                            <input type="hidden" name="quiz_id" value="<?= (int)$q['quiz_id'] ?>">
                            <button class="btn btn-secondary btn-sm" type="submit" aria-label="Delete quiz <?= Response::e($q['title']) ?>" data-confirm="Are you sure you want to delete this quiz and all its associated questions?">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Right Column: Active Quiz Authoring Workspace -->
    <div class="stack-lg">
        <!-- Quiz Configuration Card -->
        <div class="card card-lg">
            <div class="card-header">
                <h3 class="card-title"><?= $activeQuiz ? 'Edit Assessment Settings' : 'Create New Assessment' ?></h3>
            </div>

            <form action="<?= Response::url('quiz-management.php') ?>" method="POST">
                <?= CSRF::field() ?>
                <input type="hidden" name="action" value="save_quiz">
                <?php if ($activeQuiz): ?>
                    <input type="hidden" name="quiz_id" value="<?= (int)$activeQuiz['quiz_id'] ?>">
                <?php endif; ?>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="title">Quiz Title *</label>
                        <input class="form-control" type="text" id="title" name="title" required value="<?= Response::e($activeQuiz['title'] ?? '') ?>" placeholder="e.g. Operating Systems Assessment">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="category_id">Curriculum Category *</label>
                        <select class="form-control" id="category_id" name="category_id" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['category_id'] ?>" <?= ($activeQuiz && (int)$activeQuiz['category_id'] === (int)$cat['category_id']) ? 'selected' : '' ?>>
                                    <?= Response::e($cat['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label" for="module_id">Linked Module (Optional)</label>
                        <select class="form-control" id="module_id" name="module_id">
                            <option value="">-- No Direct Module --</option>
                            <?php foreach ($modules as $m): ?>
                                <option value="<?= (int)$m['module_id'] ?>" <?= ($activeQuiz && (int)$activeQuiz['module_id'] === (int)$m['module_id']) ? 'selected' : '' ?>>
                                    <?= Response::e($m['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="passing_score">Passing Percentage *</label>
                        <input class="form-control" type="number" id="passing_score" name="passing_score" min="10" max="100" value="<?= (int)($activeQuiz['passing_score'] ?? 70) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="time_limit">Time Limit (Minutes) *</label>
                        <input class="form-control" type="number" id="time_limit" name="time_limit" min="1" max="120" value="<?= (int)($activeQuiz['time_limit'] ?? 15) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Assessment Instructions &amp; Description *</label>
                    <textarea class="form-control" id="description" name="description" rows="2" required placeholder="Guidelines and instructions for students taking this test..."><?= Response::e($activeQuiz['description'] ?? '') ?></textarea>
                </div>

                <div class="flex-between">
                    <label class="flex-wrap-gap text-sm" style="gap: 0.5rem; cursor: pointer; min-height: 44px;">
                        <input type="checkbox" name="publication_status" value="published" <?= (!isset($activeQuiz) || $activeQuiz['publication_status'] === 'published') ? 'checked' : '' ?> style="width: 1.125rem; height: 1.125rem; accent-color: var(--primary);">
                        <span>Published (Visible to Students)</span>
                    </label>

                    <button class="btn btn-primary" type="submit">
                        <span><?= $activeQuiz ? 'Update Quiz Settings' : 'Create Assessment' ?></span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Questions Section (Only when a quiz is selected) -->
        <?php if ($activeQuiz): ?>
            <div class="card card-lg">
                <div class="card-header">
                    <h3 class="card-title">Questions in this Quiz</h3>
                    <span class="badge badge-primary"><?= count($activeQuiz['questions']) ?> Total</span>
                </div>

                <!-- Existing Questions List -->
                <?php if (empty($activeQuiz['questions'])): ?>
                    <div class="alert alert-warning mb-6">
                        <div class="alert-body">This quiz currently contains zero questions. Add your first question below.</div>
                    </div>
                <?php else: ?>
                    <div class="stack-md mb-6">
                        <?php foreach ($activeQuiz['questions'] as $qIdx => $ques): ?>
                            <div class="inset-box">
                                <div class="flex-between mb-2">
                                    <span class="badge badge-primary">Q<?= $qIdx + 1 ?> &bull; <?= strtoupper(str_replace('_', ' ', $ques['question_type'])) ?></span>
                                    <div class="flex-wrap-gap" style="gap: 0.5rem;">
                                        <span class="font-mono text-xs text-muted"><?= (int)$ques['points'] ?> Pt(s)</span>
                                        <form action="<?= Response::url('quiz-management.php') ?>" method="POST" class="inline-form">
                                            <?= CSRF::field() ?>
                                            <input type="hidden" name="action" value="delete_question">
                                            <input type="hidden" name="question_id" value="<?= (int)$ques['question_id'] ?>">
                                            <input type="hidden" name="quiz_id" value="<?= (int)$activeQuiz['quiz_id'] ?>">
                                            <button class="btn btn-danger btn-sm" type="submit" aria-label="Delete question <?= $qIdx + 1 ?>" data-confirm="Delete this question?">Delete</button>
                                        </form>
                                    </div>
                                </div>

                                <h4 class="mb-2" style="font-size: 0.96875rem; color: var(--text-primary);">
                                    <?= Response::e($ques['question_text']) ?>
                                </h4>

                                <div class="answer-box answer-box-correct mb-2">
                                    <strong>Correct Answer:</strong> <?= Response::e($ques['correct_answer']) ?>
                                </div>

                                <div class="text-xs text-secondary">
                                    <strong>Explanation:</strong> <?= Response::e($ques['explanation']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Add New Question Form -->
                <div style="border-top: 1px solid var(--surface-border); padding-top: 1.5rem;">
                    <h4 class="mb-4" style="font-size: 1.0625rem;">
                        + Add Question to "<?= Response::e($activeQuiz['title']) ?>"
                    </h4>

                    <form action="<?= Response::url('quiz-management.php') ?>" method="POST">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="action" value="save_question">
                        <input type="hidden" name="quiz_id" value="<?= (int)$activeQuiz['quiz_id'] ?>">

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label" for="question_type">Question Format *</label>
                                <select class="form-control" id="question_type" name="question_type" onchange="toggleQuestionOptions(this.value)">
                                    <option value="multiple_choice">Multiple Choice (Select from options)</option>
                                    <option value="identification">Identification (Typed exact answer)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="points">Point Value *</label>
                                <input class="form-control" type="number" id="points" name="points" min="1" max="10" value="1" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="question_text">Question Prompt / Statement *</label>
                            <textarea class="form-control" id="question_text" name="question_text" rows="2" required placeholder="Type the assessment question here..."></textarea>
                        </div>

                        <!-- Multiple Choice Choices Box -->
                        <div id="optionsContainer" class="inset-box mb-4">
                            <label class="form-label mb-2">Multiple Choice Options (Enter 4 choices):</label>
                            <div class="grid-2" style="gap: 0.75rem;">
                                <input class="form-control" type="text" name="options[]" placeholder="Option A">
                                <input class="form-control" type="text" name="options[]" placeholder="Option B">
                                <input class="form-control" type="text" name="options[]" placeholder="Option C">
                                <input class="form-control" type="text" name="options[]" placeholder="Option D">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="correct_answer">Correct Answer Key (Case-insensitive) *</label>
                            <input class="form-control" type="text" id="correct_answer" name="correct_answer" required placeholder="Must match one of the choices or the exact identification term">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="explanation">Pedagogical Explanation (Shown after grading) *</label>
                            <textarea class="form-control" id="explanation" name="explanation" rows="2" required placeholder="Explain why this answer is correct to help students learn..."></textarea>
                        </div>

                        <button class="btn btn-primary" type="submit">
                            <span>+ Append Question to Quiz</span>
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleQuestionOptions(type) {
    const box = document.getElementById('optionsContainer');
    if (box) {
        box.style.display = (type === 'multiple_choice') ? 'block' : 'none';
    }
}
</script>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
