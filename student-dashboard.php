<?php
/**
 * Student Dashboard
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/LearningModule.php';
require_once __DIR__ . '/models/LearningSheet.php';
require_once __DIR__ . '/models/Quiz.php';
require_once __DIR__ . '/models/QuizAttempt.php';
require_once __DIR__ . '/models/AssessmentResult.php';
require_once __DIR__ . '/models/LearningRecommendation.php';
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/services/DashboardService.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/controllers/RecommendationController.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Middleware\RoleMiddleware;
use EnriKlassroom\Services\DashboardService;
use EnriKlassroom\Controllers\RecommendationController;

RoleMiddleware::handle('shs_student');

// Handle recommendation completion action if submitted
if (isset($_POST['action']) && $_POST['action'] === 'complete_rec') {
    $recId = (int)($_POST['rec_id'] ?? 0);
    RecommendationController::markCompleted($recId);
}

$user = Auth::user();
$data = DashboardService::getStudentData(Auth::id());

$pageTitle = 'Student Learning Dashboard';
$activePage = 'dashboard';
$layoutMode = 'dashboard';
$dashNav = 'student';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Dashboard Header -->
<div class="dash-page-head">
    <div>
        <span class="badge badge-primary">SHS STUDENT PORTAL</span>
        <h1>Welcome back, <?= Response::e($user['full_name']) ?></h1>
        <p>
            <?= Response::e($user['grade_level'] ?? 'Grade 11') ?> &bull; Section <?= Response::e($user['section'] ?? 'ICT') ?> &bull; Student ID #<?= Auth::id() ?>
        </p>
    </div>
    <div class="flex-wrap-gap">
        <a class="btn btn-primary" href="<?= Response::url('ict-literacy-hub.php') ?>">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <span>ICT Literacy Hub</span>
        </a>
        <a class="btn btn-secondary" href="<?= Response::url('learning-hub.php') ?>">
            <span>Curriculum Catalog</span>
        </a>
        <a class="btn btn-secondary" href="<?= Response::url('hardware-simulation-hub.php') ?>">
            <span>Open Hardware Lab</span>
        </a>
    </div>
</div>

<!-- ICT Literacy Learning Hub Progress Summary -->
<?php
    $hubSummary = $data['ict_hub']['summary'] ?? null;
    $hubModules = $data['ict_hub']['modules'] ?? [];
?>
<?php if ($hubSummary && !empty($hubModules)): ?>
    <section class="card mb-8" aria-label="ICT Literacy Learning Hub Progress">
        <div class="card-header">
            <div>
                <span class="badge badge-primary mb-2">INTERACTIVE COMPETENCY TRACK</span>
                <h2 class="card-title" style="font-size: 1.2rem;">ICT Literacy Learning Hub</h2>
                <p class="text-xs text-muted" style="margin: 0.2rem 0 0;">
                    <?= (int)$hubSummary['modules_completed'] ?> / <?= (int)$hubSummary['total_modules'] ?> Modules Completed &bull;
                    <?= (int)$hubSummary['lessons_completed'] ?> / <?= (int)$hubSummary['total_lessons'] ?> Lessons &bull;
                    <?= (int)$hubSummary['activities_completed'] ?> / <?= (int)$hubSummary['total_activities'] ?> Activities &bull;
                    Overall: <strong><?= (int)$hubSummary['overall_progress'] ?>%</strong>
                </p>
            </div>
            <a class="btn btn-primary btn-sm" href="<?= Response::url('ict-literacy-hub.php') ?>">
                Open ICT Literacy Hub &rarr;
            </a>
        </div>

        <div class="ict-progress-track mb-4">
            <div class="ict-progress-fill <?= (int)$hubSummary['overall_progress'] === 100 ? 'is-complete' : '' ?>" style="width: <?= (int)$hubSummary['overall_progress'] ?>%;"></div>
        </div>

        <div class="grid-3">
            <?php foreach ($hubModules as $hm):
                $hmm = $hm['metrics'];
            ?>
                <div class="inset-box flex-col-card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 0.75rem;">
                    <div>
                        <div class="flex-between mb-2">
                            <div class="flex-wrap-gap" style="gap: 0.5rem;">
                                <img src="<?= Response::asset($hm['icon']) ?>" alt="<?= Response::e($hm['reference_app']) ?> icon" style="width: 28px; height: 28px;">
                                <strong style="font-size: 0.95rem;"><?= Response::e($hm['title']) ?></strong>
                            </div>
                            <span class="badge <?= $hmm['is_completed'] ? 'badge-success' : ($hmm['status'] === 'in_progress' ? 'badge-warning' : 'badge-gray') ?>">
                                <?= (int)$hmm['progress_pct'] ?>%
                            </span>
                        </div>
                        <div class="text-xs text-muted">
                            <?= Response::e($hm['reference_app']) ?> &bull; Lessons <?= (int)$hmm['lessons_done'] ?>/<?= (int)$hmm['total_lessons'] ?>
                            <?php if ($hmm['has_assessment_attempt']): ?>
                                &bull; Best Quiz: <?= (float)$hmm['best_assessment_score'] ?>%
                            <?php endif; ?>
                        </div>
                    </div>
                    <a class="btn btn-secondary btn-sm btn-block" href="<?= Response::url('ict-module.php?module=' . urlencode($hm['key'])) ?>">
                        <?= Response::e($hmm['action_label']) ?> &rarr;
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<!-- Telemetry Stat Cards -->
<div class="grid-4 mb-8">
    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-label">Assessments Completed</span>
            <span class="stat-icon" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </span>
        </div>
        <div class="stat-value"><?= $data['total_assessments'] ?></div>
    </div>

    <div class="stat-card stat-card-success">
        <div class="stat-card-top">
            <span class="stat-label">Passed Assessments</span>
            <span class="stat-icon stat-icon-success" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-success"><?= $data['passed_count'] ?></div>
    </div>

    <div class="stat-card stat-card-info">
        <div class="stat-card-top">
            <span class="stat-label">Average Score</span>
            <span class="stat-icon stat-icon-info" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-info"><?= $data['average_score'] ?>%</div>
    </div>

    <div class="stat-card stat-card-warning">
        <div class="stat-card-top">
            <span class="stat-label">Pending Recommendations</span>
            <span class="stat-icon stat-icon-warning" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-warning"><?= count($data['pending_recs']) ?></div>
    </div>
</div>

<!-- Active Learning Recommendations -->
<?php if (!empty($data['pending_recs'])): ?>
    <section class="mb-8" aria-label="Targeted learning recommendations">
        <div class="flex-between mb-4">
            <h2 style="font-size: 1.1875rem; font-weight: 800; color: var(--text-primary);">
                Targeted Learning Recommendations
            </h2>
            <span class="badge badge-warning"><?= count($data['pending_recs']) ?> Action Required</span>
        </div>

        <?php foreach ($data['pending_recs'] as $rec): ?>
            <div class="recommendation-card">
                <div class="flex-between" style="align-items: flex-start;">
                    <div style="flex: 1 1 420px;">
                        <span class="badge badge-warning mb-2">
                            <?= Response::e($rec['category_name']) ?>
                        </span>
                        <h3 style="font-size: 1rem; font-weight: 700; color: var(--primary-text); margin-bottom: 0.375rem;">
                            <?= Response::e($rec['recommendation_reason']) ?>
                        </h3>
                        <p class="text-secondary text-sm mb-4">
                            <?= Response::e($rec['recommendation_text']) ?>
                        </p>

                        <?php if (!empty($rec['module_slug'])): ?>
                            <a class="btn btn-primary btn-sm" href="<?= Response::url('learning-module.php?slug=' . urlencode($rec['module_slug'])) ?>">
                                <span>Study Module: <?= Response::e($rec['module_title']) ?> &rarr;</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <form action="<?= Response::url('student-dashboard.php') ?>" method="POST">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="action" value="complete_rec">
                        <input type="hidden" name="rec_id" value="<?= (int)$rec['rec_id'] ?>">
                        <button class="btn btn-secondary btn-sm" type="submit">
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Mark Reviewed</span>
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<!-- Assessment History & Topic Proficiency -->
<div class="grid-2 mb-8">
    <!-- Recent Quiz Attempts -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Assessment History</h3>
            <a class="text-sm" style="font-weight: 600;" href="<?= Response::url('learning-hub.php') ?>">Take Quiz &rarr;</a>
        </div>

        <?php if (empty($data['recent_attempts'])): ?>
            <div class="empty-state">
                <p class="mb-4">No assessment attempts recorded yet.</p>
                <a class="btn btn-primary btn-sm" href="<?= Response::url('learning-hub.php') ?>">
                    Take your first quiz
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Assessment</th>
                            <th>Score</th>
                            <th>Result</th>
                            <th>Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['recent_attempts'] as $att): ?>
                            <tr>
                                <td>
                                    <strong><?= Response::e($att['quiz_title']) ?></strong>
                                    <div class="text-xs text-muted">
                                        <?= date('M d, Y h:i A', strtotime($att['completed_at'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <strong><?= (int)$att['score'] ?> / <?= (int)$att['total_points'] ?></strong>
                                    <div class="text-xs text-muted"><?= (float)$att['percentage'] ?>%</div>
                                </td>
                                <td>
                                    <?php if ((float)$att['percentage'] >= (int)$att['passing_score']): ?>
                                        <span class="badge badge-success">Passed</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Needs Review</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a class="btn btn-secondary btn-sm" href="<?= Response::url('quiz-review.php?attempt_id=' . (int)$att['attempt_id']) ?>">
                                        Explanations &rarr;
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Topic Mastery & Performance -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Curriculum Topic Proficiency</h3>
            <span class="badge badge-primary">Threshold: 70%</span>
        </div>

        <?php if (empty($data['topic_performance'])): ?>
            <div class="empty-state">
                <p>Complete topic quizzes to generate your curriculum performance map.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Topic</th>
                            <th>Attempts</th>
                            <th>Avg Score</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['topic_performance'] as $top): ?>
                            <tr>
                                <td><strong><?= Response::e($top['category_name']) ?></strong></td>
                                <td><?= (int)$top['total_attempts'] ?></td>
                                <td><strong><?= round((float)$top['avg_score'], 1) ?>%</strong></td>
                                <td>
                                    <?php if ((float)$top['avg_score'] >= 70): ?>
                                        <span class="badge badge-success">Proficient</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Review Recommended</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Access Study Modules -->
<section>
    <div class="flex-between mb-4">
        <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--text-primary);">Available Learning Paths</h3>
        <a class="text-sm" style="font-weight: 600;" href="<?= Response::url('learning-hub.php') ?>">View All Modules &rarr;</a>
    </div>

    <div class="grid-4">
        <?php foreach ($data['modules'] as $mod): ?>
            <article class="card card-hover flex-col-card">
                <div>
                    <span class="badge badge-primary mb-2">
                        <?= Response::e($mod['category_name']) ?>
                    </span>
                    <h4 class="mb-2" style="font-size: 0.9375rem;">
                        <?= Response::e($mod['title']) ?>
                    </h4>
                    <p class="text-secondary text-sm mb-4">
                        <?= Response::e(mb_substr($mod['description'], 0, 90)) ?>...
                    </p>
                </div>
                <a class="btn btn-secondary btn-sm btn-block" href="<?= Response::url('learning-module.php?slug=' . urlencode($mod['slug'])) ?>">
                    Read Lesson &rarr;
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
