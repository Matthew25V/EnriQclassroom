<?php
/**
 * Learning Module Detail & Lesson Viewer
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/LearningCategory.php';
require_once __DIR__ . '/models/LearningModule.php';
require_once __DIR__ . '/models/LearningSheet.php';
require_once __DIR__ . '/models/Quiz.php';
require_once __DIR__ . '/controllers/LearningController.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Controllers\LearningController;

$slug = $_GET['slug'] ?? $_GET['id'] ?? null;
if (!$slug || !is_scalar($slug)) {
    Response::redirect('learning-hub.php');
}

$data = LearningController::show($slug);
$module = $data['module'];
$relatedQuizzes = $data['related_quizzes'];
$relatedSheets = $data['related_sheets'];

$pageTitle = $module['title'];
$activePage = 'learning';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Lesson Header -->
<section class="page-header page-header-dark">
    <div class="container">
        <nav class="breadcrumb-mono" aria-label="Breadcrumb">
            <a href="<?= Response::url('learning-hub.php') ?>">LEARNING HUB</a>
            <span aria-hidden="true">/</span>
            <a href="<?= Response::url('learning-hub.php?category=' . (int)$module['category_id']) ?>"><?= strtoupper(Response::e($module['category_name'])) ?></a>
        </nav>
        <div class="flex-between" style="flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1><?= Response::e($module['title']) ?></h1>
                <div class="flex-wrap-gap mt-3 text-sm" style="color: var(--text-light-muted);">
                    <span class="font-mono text-xs">Duration: <?= Response::e($module['estimated_duration']) ?></span>
                    <span aria-hidden="true">&bull;</span>
                    <span class="badge badge-dark-accent"><?= Response::e($module['difficulty_level']) ?></span>
                    <span aria-hidden="true">&bull;</span>
                    <span>Author: <?= Response::e($module['author_name'] ?? 'Faculty Member') ?></span>
                </div>
            </div>
            <?php if (Auth::isTeacher() || Auth::isAdmin()): ?>
                <div class="flex-wrap-gap" style="gap: 0.5rem;">
                    <a class="btn btn-secondary btn-sm" href="<?= Response::url('teacher-dashboard.php?edit_module=' . (int)$module['module_id'] . '#moduleForm') ?>">
                        Edit Module
                    </a>
                    <form action="<?= Response::url('teacher-dashboard.php') ?>" method="POST" class="inline-form">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="action" value="delete_module">
                        <input type="hidden" name="module_id" value="<?= (int)$module['module_id'] ?>">
                        <input type="hidden" name="redirect_to" value="learning-hub.php">
                        <button class="btn btn-danger btn-sm" type="submit" data-confirm="Are you sure you want to permanently remove the module &quot;<?= Response::e($module['title']) ?>&quot;?">
                            Remove Module
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="container section-pb">
    <div class="grid-sidebar-right">
        <!-- Main Lesson Content -->
        <div>
            <!-- Learning Objectives Box -->
            <div class="objectives-box">
                <h3>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                    <span>Targeted Learning Objectives</span>
                </h3>
                <div class="lesson-body">
                    <?= Response::markdown($module['learning_objectives']) ?>
                </div>
            </div>

            <!-- Structured Lesson Article -->
            <article class="card card-lg">
                <p class="mb-6" style="font-size: 1.03125rem; color: var(--text-secondary); padding-bottom: 1rem; border-bottom: 1px solid var(--surface-border);">
                    <?= Response::e($module['description']) ?>
                </p>

                <div class="lesson-body">
                    <?= Response::markdown($module['content']) ?>
                </div>

                <!-- Practical Review Section -->
                <div class="inset-box mt-6" style="border-left: 3px solid var(--primary);">
                    <h3 class="mb-2" style="font-size: 1rem; color: var(--primary-text);">
                        Practical Exercise &amp; Self-Check
                    </h3>
                    <p class="text-secondary text-sm">
                        Summarize the 3 key takeaways from this lesson in your ICT study notebook. Then complete the related assessment to verify your mastery.
                    </p>
                </div>
            </article>
        </div>

        <!-- Sticky Sidebar: Related Assessments & Sheets -->
        <aside class="stack-md sticky-sidebar">
            <!-- Related Quizzes -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Topic Assessments</h3>
                </div>

                <?php if (empty($relatedQuizzes)): ?>
                    <p class="text-secondary text-sm">No assessments published for this lesson yet.</p>
                <?php else: ?>
                    <div class="stack-sm">
                        <?php foreach ($relatedQuizzes as $q): ?>
                            <div class="inset-box">
                                <strong style="font-size: 0.9rem; display: block; margin-bottom: 0.25rem; color: var(--text-primary);">
                                    <?= Response::e($q['title']) ?>
                                </strong>
                                <p class="text-xs text-secondary mb-3">
                                    <?= Response::e(mb_substr($q['description'], 0, 75)) ?>...
                                </p>
                                <a class="btn btn-primary btn-sm btn-block" href="<?= Response::url('take-quiz.php?id=' . (int)$q['quiz_id']) ?>">
                                    Take Assessment &rarr;
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Related Digital Sheets -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Learning Sheets</h3>
                </div>

                <?php if (empty($relatedSheets)): ?>
                    <p class="text-secondary text-sm">No downloadable sheets for this category yet.</p>
                <?php else: ?>
                    <div class="stack-sm">
                        <?php foreach ($relatedSheets as $s): ?>
                            <div class="inset-box">
                                <strong style="font-size: 0.875rem; display: block; margin-bottom: 0.25rem; color: var(--text-primary);">
                                    <?= Response::e($s['title']) ?>
                                </strong>
                                <span class="font-mono text-xs text-muted">
                                    <?= round((int)$s['file_size'] / 1024, 1) ?> KB &bull; PDF
                                </span>
                                <div class="mt-3">
                                    <a class="btn btn-secondary btn-sm btn-block" href="<?= Response::url('download-sheet.php?id=' . (int)$s['sheet_id']) ?>">
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                        <span>Download Sheet</span>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 3D Hardware Simulation Card -->
            <div class="card card-dark">
                <span class="badge badge-dark-accent mb-2">3D SIMULATION</span>
                <h4 class="mb-2" style="font-size: 1rem; color: #ffffff;">Hardware Assembly Lab</h4>
                <p class="text-sm mb-4" style="color: var(--text-light-muted);">
                    Practice component installations inside the interactive WebGL motherboard simulator.
                </p>
                <a class="btn btn-primary btn-sm btn-block" href="<?= Response::url('hardware-simulation-hub.php') ?>">
                    Launch Lab &rarr;
                </a>
            </div>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
