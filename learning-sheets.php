<?php
/**
 * Digital Learning Sheets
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
require_once __DIR__ . '/models/LearningSheet.php';
require_once __DIR__ . '/controllers/LearningSheetController.php';

use EnriKlassroom\Core\Response;
use EnriKlassroom\Core\Auth;
use EnriKlassroom\Controllers\LearningSheetController;

$data = LearningSheetController::index();

$pageTitle = 'Digital Learning Sheets';
$activePage = 'sheets';

require __DIR__ . '/views/layouts/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="page-header-row">
            <div>
                <span class="badge badge-primary">DOWNLOADABLE WORKSHEETS</span>
                <h1>Digital Learning Sheets</h1>
                <p>Guided printable study sheets, reference guides, and hands-on exercises for Senior High School ICT.</p>
            </div>

            <?php if (Auth::isTeacher() || Auth::isAdmin()): ?>
                <div>
                    <a class="btn btn-primary" href="<?= Response::url('teacher-dashboard.php#uploadForm') ?>">
                        + Upload New Worksheet
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="container section-pb">
    <!-- Filter and Search -->
    <div class="card card-compact mb-6">
        <form action="<?= Response::url('learning-sheets.php') ?>" method="GET" class="filter-form filter-form-3">
            <div>
                <label class="form-label" for="search">Search Learning Sheets</label>
                <input class="form-control" type="text" id="search" name="search" value="<?= Response::e($data['search_term']) ?>" placeholder="e.g. IPOS, Motherboard, Keyboard Shortcuts...">
            </div>

            <div>
                <label class="form-label" for="category">Curriculum Category</label>
                <select class="form-control" id="category" name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($data['categories'] as $cat): ?>
                        <option value="<?= (int)$cat['category_id'] ?>" <?= $data['selected_category'] === (int)$cat['category_id'] ? 'selected' : '' ?>>
                            <?= Response::e($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-actions">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a class="btn btn-secondary" href="<?= Response::url('learning-sheets.php') ?>">Reset</a>
            </div>
        </form>
    </div>

    <!-- Category Quick Filter Pills -->
    <div class="pill-scroll" aria-label="Learning sheets category filter">
        <a class="btn btn-sm <?= empty($data['selected_category']) ? 'btn-primary' : 'btn-secondary' ?>" href="<?= Response::url('learning-sheets.php') ?>">
            All Sheets
        </a>
        <?php foreach ($data['categories'] as $cat): ?>
            <a class="btn btn-sm <?= $data['selected_category'] === (int)$cat['category_id'] ? 'btn-primary' : 'btn-secondary' ?>"
               href="<?= Response::url('learning-sheets.php?category=' . (int)$cat['category_id']) ?>">
                <?= Response::e($cat['category_name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="flex-between mb-4">
        <h2 style="font-size: 1.15rem; font-weight: 800; color: var(--text-primary); margin: 0;">
            Available Worksheets &amp; Reference Guides
        </h2>
        <span class="font-mono text-xs text-muted">
            Showing <?= count($data['sheets']) ?> Downloadable PDF Sheet<?= count($data['sheets']) === 1 ? '' : 's' ?>
        </span>
    </div>

    <!-- Sheets Grid -->
    <?php if (empty($data['sheets'])): ?>
        <div class="card empty-state">
            <h3 class="mb-2" style="font-size: 1.125rem; color: var(--text-primary);">No learning sheets found</h3>
            <p class="text-sm mb-4">Try modifying your search query or category selection.</p>
            <a class="btn btn-primary" href="<?= Response::url('learning-sheets.php') ?>">View All Sheets</a>
        </div>
    <?php else: ?>
        <div class="grid-3">
            <?php foreach ($data['sheets'] as $sheet): ?>
                <article class="card card-hover flex-col-card">
                    <div>
                        <div class="flex-between mb-3">
                            <span class="badge badge-primary"><?= Response::e($sheet['category_name']) ?></span>
                            <span class="font-mono text-xs text-muted">
                                <?= round((int)$sheet['file_size'] / 1024, 1) ?> KB
                            </span>
                        </div>

                        <h3 class="mb-2" style="font-size: 1.0625rem;">
                            <?= Response::e($sheet['title']) ?>
                        </h3>

                        <p class="text-secondary text-sm mb-4">
                            <?= Response::e($sheet['description']) ?>
                        </p>
                    </div>

                    <div class="card-footer-row">
                        <span class="text-xs text-muted">
                            By <?= Response::e($sheet['uploader_name'] ?? 'Faculty') ?>
                        </span>

                        <a class="btn btn-primary btn-sm" href="<?= Response::url('download-sheet.php?id=' . (int)$sheet['sheet_id']) ?>">
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            <span>Download</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
