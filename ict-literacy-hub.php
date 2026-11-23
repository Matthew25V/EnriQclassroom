<?php
/**
 * ICT Literacy Learning Hub Overview
 * Dedicated learning journey covering Word Processing, Database Applications, and Web Designing.
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Controllers\IctHubController;

$data = IctHubController::overview();
$modules = $data['modules'];
$summary = $data['summary'];

$pageTitle = 'ICT Literacy Learning Hub';
$activePage = 'learning';
$layoutMode = 'dashboard';
$dashNav = 'ict-hub';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Hub Banner -->
<div class="dash-page-head">
    <div>
        <span class="badge badge-primary">CORE ICT COMPETENCY PATHWAYS</span>
        <h1>ICT Literacy Learning Hub</h1>
        <p>
            Build foundational mastery in Word Processing, Database Applications, and Web Designing through diagnostic readiness checks, structured lessons, hands-on activities, and graded assessments.
        </p>
    </div>
    <div class="flex-wrap-gap">
        <span class="badge badge-dark-accent" style="font-size: 0.85rem; padding: 0.5rem 0.9rem;">
            Overall Mastery: <?= (int)$summary['overall_progress'] ?>%
        </span>
    </div>
</div>

<!-- Live Learning Progress Overview -->
<section class="mb-8" aria-label="Learning progress overview">
    <div class="card card-compact mb-4">
        <div class="flex-between mb-2">
            <div>
                <h2 style="font-size: 1rem; font-weight: 700; color: var(--text-primary); margin: 0;">
                    Overall Learning Progress
                </h2>
                <p class="text-xs text-muted" style="margin: 0.15rem 0 0;">
                    Updates automatically as you complete diagnostics, lessons, hands-on activities, and assessments.
                </p>
            </div>
            <strong class="font-mono" style="font-size: 1.05rem; color: var(--royal);">
                <?= (int)$summary['overall_progress'] ?>%
            </strong>
        </div>
        <div class="ict-progress-track" role="progressbar" aria-valuenow="<?= (int)$summary['overall_progress'] ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="ict-progress-fill <?= (int)$summary['overall_progress'] === 100 ? 'is-complete' : '' ?>" style="width: <?= (int)$summary['overall_progress'] ?>%;"></div>
        </div>
    </div>

    <div class="grid-4">
        <div class="stat-card">
            <div class="stat-card-top">
                <span class="stat-label">Modules Started</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                </span>
            </div>
            <div class="stat-value"><?= (int)$summary['modules_started'] ?> / <?= (int)$summary['total_modules'] ?></div>
            <div class="text-xs text-muted mt-1"><?= (int)$summary['modules_completed'] ?> Completed</div>
        </div>

        <div class="stat-card stat-card-info">
            <div class="stat-card-top">
                <span class="stat-label">Lessons Completed</span>
                <span class="stat-icon stat-icon-info" aria-hidden="true">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </span>
            </div>
            <div class="stat-value stat-value-info"><?= (int)$summary['lessons_completed'] ?> / <?= (int)$summary['total_lessons'] ?></div>
            <div class="text-xs text-muted mt-1">6 structured sections per module</div>
        </div>

        <div class="stat-card stat-card-warning">
            <div class="stat-card-top">
                <span class="stat-label">Activities Completed</span>
                <span class="stat-icon stat-icon-warning" aria-hidden="true">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </span>
            </div>
            <div class="stat-value stat-value-warning"><?= (int)$summary['activities_completed'] ?> / <?= (int)$summary['total_activities'] ?></div>
            <div class="text-xs text-muted mt-1">Interactive practical labs</div>
        </div>

        <div class="stat-card stat-card-success">
            <div class="stat-card-top">
                <span class="stat-label">Assessments Passed</span>
                <span class="stat-icon stat-icon-success" aria-hidden="true">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </span>
            </div>
            <div class="stat-value stat-value-success"><?= (int)$summary['assessments_passed'] ?> / <?= (int)$summary['total_assessments'] ?></div>
            <div class="text-xs text-muted mt-1">
                Average Score: <?= $summary['average_assessment_score'] !== null ? $summary['average_assessment_score'] . '%' : 'No attempts yet' ?>
            </div>
        </div>
    </div>
</section>

<!-- Three Competency Area Cards -->
<section aria-label="Core ICT Literacy Modules">
    <div class="flex-between mb-4">
        <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-primary);">
            Choose a Learning Module
        </h2>
        <span class="text-xs font-mono text-muted">3 FOUNDATIONAL MODULES &bull; SELF-PACED</span>
    </div>

    <div class="grid-3">
        <?php foreach ($modules as $mod):
            $m = $mod['metrics'];
            $statusBadgeClass = match ($m['status']) {
                'completed'   => 'badge-success',
                'in_progress' => 'badge-warning',
                default       => 'badge-gray',
            };
        ?>
            <article class="card card-hover ict-module-card">
                <div>
                    <!-- Icon + App Tag + Completion Status -->
                    <div class="ict-module-head mb-3">
                        <div class="ict-module-brand">
                            <div class="ict-module-icon-wrap">
                                <img src="<?= Response::asset($mod['icon']) ?>" alt="<?= Response::e($mod['reference_app']) ?> icon">
                            </div>
                            <div>
                                <span class="badge badge-primary" style="font-size: 0.6875rem;">
                                    <?= Response::e($mod['reference_app']) ?>
                                </span>
                                <div class="text-xs text-muted mt-1 font-mono">
                                    Module <?= Response::e($mod['number']) ?> &bull; <?= Response::e($mod['estimated_time']) ?>
                                </div>
                            </div>
                        </div>
                        <span class="badge <?= $statusBadgeClass ?>">
                            <?= Response::e($m['status_label']) ?>
                        </span>
                    </div>

                    <!-- Title & Summary -->
                    <h3 class="mb-2" style="font-size: 1.2rem; color: var(--text-primary);">
                        <?= Response::e($mod['title']) ?>
                    </h3>
                    <p class="text-secondary text-sm mb-3">
                        <?= Response::e($mod['short_description']) ?>
                    </p>

                    <!-- Guiding Question -->
                    <div class="ict-guiding-box mb-3">
                        <span class="ict-guiding-label">Guiding Question</span>
                        <span>&ldquo;<?= Response::e($mod['guiding_question']) ?>&rdquo;</span>
                    </div>

                    <!-- Learning Objectives -->
                    <div class="mb-4">
                        <div class="text-xs font-mono mb-1" style="font-weight: 700; color: var(--text-primary); text-transform: uppercase;">
                            Learning Objectives
                        </div>
                        <ul class="ict-objectives-list">
                            <?php foreach ($mod['objectives'] as $obj): ?>
                                <li><?= Response::e($obj) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Module Progress & Action Footer -->
                <div>
                    <div class="flex-between text-xs mb-1">
                        <span class="text-muted font-mono">MODULE PROGRESS</span>
                        <strong class="font-mono" style="color: var(--royal);"><?= (int)$m['progress_pct'] ?>%</strong>
                    </div>
                    <div class="ict-progress-track mb-3">
                        <div class="ict-progress-fill <?= $m['is_completed'] ? 'is-complete' : '' ?>" style="width: <?= (int)$m['progress_pct'] ?>%;"></div>
                    </div>

                    <div class="ict-milestones-row mb-4">
                        <span class="ict-milestone-chip <?= $m['diagnostic_completed'] ? 'is-done' : '' ?>">
                            <?= $m['diagnostic_completed'] ? '✓' : '○' ?> Diagnostic
                        </span>
                        <span class="ict-milestone-chip <?= $m['lessons_done'] >= $m['total_lessons'] ? 'is-done' : '' ?>">
                            <?= $m['lessons_done'] >= $m['total_lessons'] ? '✓' : '○' ?> Lessons <?= (int)$m['lessons_done'] ?>/<?= (int)$m['total_lessons'] ?>
                        </span>
                        <span class="ict-milestone-chip <?= $m['activity_completed'] ? 'is-done' : '' ?>">
                            <?= $m['activity_completed'] ? '✓' : '○' ?> Activity
                        </span>
                        <span class="ict-milestone-chip <?= $m['assessment_passed'] ? 'is-done' : '' ?>">
                            <?= $m['assessment_passed'] ? '✓' : '○' ?> Quiz <?= $m['has_assessment_attempt'] ? '(' . (float)$m['best_assessment_score'] . '%)' : '' ?>
                        </span>
                    </div>

                    <?php if ($m['status'] === 'not_started'): ?>
                        <form action="<?= Response::url('ict-hub-action.php') ?>" method="POST">
                            <?= CSRF::field() ?>
                            <input type="hidden" name="action" value="start_module">
                            <input type="hidden" name="module_key" value="<?= Response::e($mod['key']) ?>">
                            <button class="btn btn-primary btn-block" type="submit">
                                <span><?= Response::e($m['action_label']) ?></span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <a class="btn <?= $m['is_completed'] ? 'btn-secondary' : 'btn-primary' ?> btn-block"
                           href="<?= Response::url('ict-module.php?module=' . urlencode($mod['key'])) ?>">
                            <span><?= Response::e($m['action_label']) ?></span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
