<?php
/**
 * Interactive Quiz Runner
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/Quiz.php';
require_once __DIR__ . '/models/QuizQuestion.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/controllers/AssessmentController.php';

use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Controllers\AssessmentController;

$quizId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$quizId) {
    Response::redirect('learning-hub.php');
}

$data = AssessmentController::takeQuiz($quizId);
$quiz = $data['quiz'];

$pageTitle = "Take Assessment: {$quiz['title']}";
$activePage = 'learning';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Header -->
<section class="page-header page-header-dark">
    <div class="container container-narrow">
        <div class="breadcrumb-mono">
            <span>ASSESSMENT</span>
            <span aria-hidden="true">&bull;</span>
            <span><?= strtoupper(Response::e($quiz['category_name'])) ?></span>
        </div>
        <h1><?= Response::e($quiz['title']) ?></h1>
        <p><?= Response::e($quiz['description']) ?></p>

        <div class="flex-wrap-gap mt-4 font-mono text-xs" style="color: #ff9c82;">
            <span class="badge badge-dark-accent"><?= count($quiz['questions']) ?> Questions</span>
            <span class="badge badge-dark-accent">Passing Score: <?= (int)$quiz['passing_score'] ?>%</span>
            <span class="badge badge-dark-accent">Time Limit: <?= (int)$quiz['time_limit'] ?> Mins</span>
        </div>
    </div>
</section>

<!-- Live Sticky Quiz Progress Indicator -->
<div class="quiz-progress-bar" aria-label="Assessment completion progress">
    <div class="container container-narrow">
        <div class="flex-between text-xs font-mono">
            <span style="color: var(--text-secondary); font-weight: 600;">ASSESSMENT PROGRESS</span>
            <span id="quizProgressLabel" style="color: var(--primary-text); font-weight: 700;">0 / <?= count($quiz['questions']) ?> Answered</span>
        </div>
        <div class="quiz-progress-track">
            <div class="quiz-progress-fill" id="quizProgressFill"></div>
        </div>
    </div>
</div>

<section class="container container-narrow section-pb">
    <form action="<?= Response::url('process-quiz.php') ?>" method="POST" id="quizRunnerForm">
        <?= CSRF::field() ?>
        <input type="hidden" name="quiz_id" value="<?= (int)$quiz['quiz_id'] ?>">
        <input type="hidden" name="submission_nonce" value="<?= Response::e($data['submission_nonce']) ?>">

        <?php foreach ($quiz['questions'] as $idx => $q): ?>
            <fieldset class="quiz-card" id="q_card_<?= (int)$q['question_id'] ?>" style="border-style: solid;">
                <div class="card-header">
                    <span class="font-mono text-xs" style="font-weight: 700; color: var(--primary-text);">
                        QUESTION <?= $idx + 1 ?> OF <?= count($quiz['questions']) ?>
                    </span>
                    <span class="badge badge-gray"><?= (int)$q['points'] ?> Point<?= (int)$q['points'] > 1 ? 's' : '' ?></span>
                </div>

                <legend class="mb-4" style="font-family: var(--font-display); font-size: 1.0625rem; font-weight: 700; color: var(--text-primary); line-height: 1.45; width: 100%;">
                    <?= Response::e($q['question_text']) ?>
                </legend>

                <?php if ($q['question_type'] === 'multiple_choice' && !empty($q['options'])): ?>
                    <div class="stack-sm">
                        <?php foreach ($q['options'] as $optIdx => $option): ?>
                            <label class="option-label">
                                <input type="radio"
                                       name="answers[<?= (int)$q['question_id'] ?>]"
                                       value="<?= Response::e($option) ?>"
                                       required>
                                <span style="font-size: 0.9375rem;"><?= Response::e($option) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- Identification Question -->
                    <div class="form-group mt-2" style="margin-bottom: 0;">
                        <label class="form-label" for="ans_<?= (int)$q['question_id'] ?>">
                            Type your identification answer:
                        </label>
                        <input class="form-control"
                               type="text"
                               id="ans_<?= (int)$q['question_id'] ?>"
                               name="answers[<?= (int)$q['question_id'] ?>]"
                               required
                               placeholder="Enter term or acronym...">
                    </div>
                <?php endif; ?>
            </fieldset>
        <?php endforeach; ?>

        <!-- Submit Bar -->
        <div class="quiz-submit-bar">
            <a class="btn btn-secondary" href="<?= Response::url('learning-hub.php') ?>" data-confirm="Are you sure you wish to leave this quiz? Unsubmitted answers will be discarded.">
                Cancel Assessment
            </a>
            <button class="btn btn-primary btn-lg" type="submit" data-confirm="Are you ready to submit your answers for automated grading?">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Submit Answers for Grading</span>
            </button>
        </div>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('quizRunnerForm');
    const fill = document.getElementById('quizProgressFill');
    const label = document.getElementById('quizProgressLabel');
    if (!form || !fill || !label) return;
    const total = <?= count($quiz['questions']) ?>;
    const updateProgress = () => {
        const answered = new Set();
        form.querySelectorAll('input[type="radio"]:checked').forEach(el => answered.add(el.name));
        form.querySelectorAll('input[type="text"]').forEach(el => {
            if (el.value.trim() !== '') answered.add(el.name);
        });
        const count = answered.size;
        const pct = total > 0 ? Math.round((count / total) * 100) : 0;
        fill.style.width = pct + '%';
        label.textContent = count + ' / ' + total + ' Answered';
    };
    form.addEventListener('change', updateProgress);
    form.addEventListener('input', updateProgress);
    form.addEventListener('submit', () => {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
        }
    });
    updateProgress();
});
</script>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
