<?php
/**
 * Learning Hub Catalog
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
require_once __DIR__ . '/models/Quiz.php';
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/controllers/LearningController.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Controllers\LearningController;

// Allow teachers and admins to remove a module directly from the catalog
if (isset($_POST['action']) && $_POST['action'] === 'delete_module') {
    $modId = (int)($_POST['module_id'] ?? 0);
    LearningController::delete($modId);
}

$data = LearningController::index();

$pageTitle = 'Learning Hub — ICT Curriculum Modules';
$activePage = 'learning';

require __DIR__ . '/views/layouts/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="page-header-row">
            <div>
                <span class="badge badge-primary">SHS ICT CURRICULUM</span>
                <h1>Learning Hub</h1>
                <p>Explore structured ICT learning modules organized across 8 foundational computing domains.</p>
            </div>
            <?php if (Auth::isTeacher() || Auth::isAdmin()): ?>
                <div class="flex-wrap-gap">
                    <a class="btn btn-secondary" href="<?= Response::url('teacher-dashboard.php#moduleManager') ?>">
                        Manage Modules
                    </a>
                    <a class="btn btn-primary" href="<?= Response::url('teacher-dashboard.php#moduleForm') ?>">
                        + New Module
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="container section-pb">
    <!-- Featured ICT Literacy Learning Hub Callout -->
    <div class="card card-compact mb-6" style="border-left: 4px solid var(--royal);">
        <div class="flex-between">
            <div>
                <span class="badge badge-primary mb-2">NEW INTERACTIVE PATHWAY</span>
                <h2 style="font-size: 1.15rem; font-weight: 800; color: var(--text-primary); margin: 0 0 0.25rem;">
                    ICT Literacy Learning Hub: Word Processing, Databases &amp; Web Designing
                </h2>
                <p class="text-sm text-secondary" style="margin: 0;">
                    Practice Microsoft Word formatting, Microsoft Access table queries, and Visual Studio Code web layers with diagnostic checks and progress tracking.
                </p>
            </div>
            <a class="btn btn-primary" href="<?= Response::url('ict-literacy-hub.php') ?>">
                Launch ICT Literacy Hub &rarr;
            </a>
        </div>
    </div>

    <!-- Filter and Search Bar -->
    <div class="card card-compact mb-6">
        <form action="<?= Response::url('learning-hub.php') ?>" method="GET" class="filter-form">
            <div>
                <label class="form-label" for="search">Search Modules &amp; Topics</label>
                <input class="form-control" type="text" id="search" name="search" value="<?= Response::e($data['search_term']) ?>" placeholder="e.g. CPU, IPOS, Operating Systems, RAM...">
            </div>

            <div>
                <label class="form-label" for="category">Filter Category</label>
                <select class="form-control" id="category" name="category">
                    <option value="">All 8 Categories</option>
                    <?php foreach ($data['categories'] as $cat): ?>
                        <option value="<?= (int)$cat['category_id'] ?>" <?= $data['selected_category'] === (int)$cat['category_id'] ? 'selected' : '' ?>>
                            <?= Response::e($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="form-label" for="difficulty">Difficulty</label>
                <select class="form-control" id="difficulty" name="difficulty">
                    <option value="">All Levels</option>
                    <option value="Beginner" <?= $data['selected_diff'] === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                    <option value="Intermediate" <?= $data['selected_diff'] === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                    <option value="Advanced" <?= $data['selected_diff'] === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                </select>
            </div>

            <div class="filter-actions">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a class="btn btn-secondary" href="<?= Response::url('learning-hub.php') ?>">Reset</a>
            </div>
        </form>
    </div>

    <!-- Category Quick Navigation Pills -->
    <div class="pill-scroll" aria-label="Curriculum category quick filter">
        <a class="btn btn-sm <?= empty($data['selected_category']) ? 'btn-primary' : 'btn-secondary' ?>" href="<?= Response::url('learning-hub.php') ?>">
            All Topics
        </a>
        <?php foreach ($data['categories'] as $cat): ?>
            <a class="btn btn-sm <?= $data['selected_category'] === (int)$cat['category_id'] ? 'btn-primary' : 'btn-secondary' ?>"
               href="<?= Response::url('learning-hub.php?category=' . (int)$cat['category_id']) ?>">
                <?= Response::e($cat['category_name']) ?> (<?= (int)$cat['module_count'] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Modules Grid -->
    <?php if (empty($data['modules'])): ?>
        <div class="card empty-state">
            <h3 class="mb-2" style="font-size: 1.125rem; color: var(--text-primary);">No modules matched your criteria</h3>
            <p class="text-sm mb-4">Try adjusting your search terms or clearing the selected category filters.</p>
            <a class="btn btn-primary" href="<?= Response::url('learning-hub.php') ?>">Reset Filters</a>
        </div>
    <?php else: ?>
        <div class="grid-3">
            <?php foreach ($data['modules'] as $mod): ?>
                <article class="card card-hover flex-col-card">
                    <div>
                        <div class="flex-between mb-3">
                            <span class="badge badge-primary"><?= Response::e($mod['category_name']) ?></span>
                            <span class="badge badge-gray"><?= Response::e($mod['estimated_duration']) ?></span>
                        </div>

                        <h3 class="mb-2" style="font-size: 1.0625rem;">
                            <?= Response::e($mod['title']) ?>
                        </h3>

                        <p class="text-secondary text-sm mb-4">
                            <?= Response::e($mod['description']) ?>
                        </p>
                    </div>

                    <div class="card-footer-row">
                        <span class="badge badge-<?= $mod['difficulty_level'] === 'Beginner' ? 'success' : 'warning' ?>">
                            <?= Response::e($mod['difficulty_level']) ?>
                        </span>
                        <div class="flex-wrap-gap" style="gap: 0.4rem;">
                            <?php if (Auth::isTeacher() || Auth::isAdmin()): ?>
                                <a class="btn btn-secondary btn-sm" href="<?= Response::url('teacher-dashboard.php?edit_module=' . (int)$mod['module_id'] . '#moduleForm') ?>" title="Edit Module">
                                    Edit
                                </a>
                                <form action="<?= Response::url('learning-hub.php') ?>" method="POST" class="inline-form">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="action" value="delete_module">
                                    <input type="hidden" name="module_id" value="<?= (int)$mod['module_id'] ?>">
                                    <input type="hidden" name="redirect_to" value="learning-hub.php">
                                    <button class="btn btn-danger btn-sm" type="submit" aria-label="Remove module <?= Response::e($mod['title']) ?>" data-confirm="Remove the module &quot;<?= Response::e($mod['title']) ?>&quot; from the curriculum?">
                                        Remove
                                    </button>
                                </form>
                            <?php endif; ?>
                            <a class="btn btn-primary btn-sm" href="<?= Response::url('learning-module.php?slug=' . urlencode($mod['slug'])) ?>">
                                Start Lesson &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
