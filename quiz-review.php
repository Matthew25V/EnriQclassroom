<?php
/**
 * Instant Assessment Feedback & Explanatory Review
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
require_once __DIR__ . '/models/QuizAttempt.php';
require_once __DIR__ . '/models/LearningRecommendation.php';
require_once __DIR__ . '/models/LearningCategory.php';
require_once __DIR__ . '/models/LearningModule.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/controllers/AssessmentController.php';

use EnriKlassroom\Core\Response;
use EnriKlassroom\Controllers\AssessmentController;

$attemptId = isset($_GET['attempt_id']) ? (int)$_GET['attempt_id'] : 0;
if (!$attemptId) {
    Response::redirect('student-dashboard.php');
}

$data = AssessmentController::review($attemptId);
$attempt = $data['attempt'];
$answers = $data['answers'];
$recommendations = $data['recommendations'];

$isPassed = (float)$attempt['percentage'] >= (int)$attempt['passing_score'];

$pageTitle = "Assessment Results: {$attempt['quiz_title']}";
$activePage = 'learning';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Scorecard Banner -->
<section class="page-header page-header-dark">
    <div class="container container-narrow">
        <div class="page-header-row">
            <div>
                <span class="badge badge-dark-accent mb-2">
                    ASSESSMENT RESULT &bull; <?= strtoupper(Response::e($attempt['category_name'])) ?>
                </span>
                <h1><?= Response::e($attempt['quiz_title']) ?></h1>
                <p>
                    Student: <?= Response::e($attempt['student_name']) ?> &bull; Completed on <?= date('M d, Y h:i A', strtotime($attempt['completed_at'])) ?>
                </p>
            </div>

            <!-- Score Badge Box -->
            <div class="score-box">
                <span class="font-mono text-xs" style="color: var(--text-light-muted); text-transform: uppercase;">Final Score</span>
                <div style="font-family: var(--font-display); font-size: 2.25rem; font-weight: 800; color: <?= $isPassed ? '#34d399' : '#f87171' ?>; line-height: 1.15; margin: 0.25rem 0;">
                    <?= (float)$attempt['percentage'] ?>%
                </div>
                <div class="font-mono text-xs mb-3" style="color: var(--text-light-muted);">
                    <?= (int)$attempt['score'] ?> / <?= (int)$attempt['total_points'] ?> Points
                </div>
                <?php if ($isPassed): ?>
                    <span class="badge badge-success">Passed (&ge; <?= (int)$attempt['passing_score'] ?>%)</span>
                <?php else: ?>
                    <span class="badge badge-danger">Needs Remediation (&lt; <?= (int)$attempt['passing_score'] ?>%)</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="container container-narrow section-pb">
    <!-- Automated Remedial Recommendations Alert -->
    <?php if (!$isPassed && !empty($recommendations)): ?>
        <div class="card mb-8" style="background-color: var(--error-bg); border-color: var(--error-border); border-left: 4px solid var(--error);">
            <h2 class="mb-2" style="font-size: 1.0625rem; color: var(--error-text);">
                Automated Personalized Learning Recommendations
            </h2>
            <p class="text-sm mb-4" style="color: #7f1d1d;">
                Your score is below the 70% curriculum proficiency threshold. Targeted remedial guidance has been assigned to your dashboard:
            </p>
            <div class="stack-sm">
                <?php foreach ($recommendations as $rec): ?>
                    <div class="inset-box" style="background-color: rgba(255,255,255,0.85); border-color: var(--error-border); color: #7f1d1d; font-size: 0.875rem;">
                        &bull; <?= Response::e($rec['recommendation_text']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Explanatory Breakdown Header -->
    <div class="section-header-row">
        <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--text-primary);">
            Question-by-Question Diagnostic Review
        </h2>
        <div class="flex-wrap-gap">
            <a class="btn btn-secondary btn-sm" href="<?= Response::url('take-quiz.php?id=' . (int)$attempt['quiz_id']) ?>">
                Retake Assessment
            </a>
            <a class="btn btn-primary btn-sm" href="<?= Response::url('student-dashboard.php') ?>">
                Return to Dashboard
            </a>
        </div>
    </div>

    <!-- Question Answers with Server-Side Explanations -->
    <div class="stack-md">
        <?php foreach ($answers as $idx => $ans): ?>
            <article class="card" style="border-left: 4px solid <?= $ans['is_correct'] ? 'var(--success)' : 'var(--error)' ?>;">
                <div class="flex-between mb-3">
                    <span class="font-mono text-xs text-muted" style="font-weight: 700;">
                        QUESTION <?= $idx + 1 ?>
                    </span>
                    <?php if ($ans['is_correct']): ?>
                        <span class="badge badge-success">+<?= (int)$ans['awarded_points'] ?> / <?= (int)$ans['max_points'] ?> Points</span>
                    <?php else: ?>
                        <span class="badge badge-danger">0 / <?= (int)$ans['max_points'] ?> Points</span>
                    <?php endif; ?>
                </div>

                <h3 class="mb-4" style="font-size: 1.03125rem; color: var(--text-primary);">
                    <?= Response::e($ans['question_text']) ?>
                </h3>

                <div class="grid-2 mb-4" style="gap: 0.75rem;">
                    <div class="answer-box <?= $ans['is_correct'] ? 'answer-box-correct' : 'answer-box-wrong' ?>">
                        <span class="font-mono text-xs" style="display: block; opacity: 0.8; margin-bottom: 0.2rem;">YOUR ANSWER</span>
                        <strong><?= Response::e($ans['submitted_answer'] ?: '(No Answer Submitted)') ?></strong>
                    </div>

                    <div class="answer-box answer-box-correct">
                        <span class="font-mono text-xs" style="display: block; opacity: 0.8; margin-bottom: 0.2rem;">CORRECT ANSWER</span>
                        <strong><?= Response::e($ans['correct_answer']) ?></strong>
                    </div>
                </div>

                <!-- Instant Pedagogical Explanation -->
                <div class="inset-box text-sm text-secondary">
                    <strong class="font-mono text-xs" style="color: var(--primary-text); display: block; text-transform: uppercase; margin-bottom: 0.25rem;">
                        Pedagogical Explanation
                    </strong>
                    <?= Response::e($ans['explanation']) ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-6">
        <a class="btn btn-primary btn-lg" href="<?= Response::url('student-dashboard.php') ?>">
            &larr; Return to Student Learning Dashboard
        </a>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
