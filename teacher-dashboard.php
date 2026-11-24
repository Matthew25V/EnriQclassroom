<?php
/**
 * ICT Teacher Dashboard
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
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/LearningCategory.php';
require_once __DIR__ . '/models/LearningModule.php';
require_once __DIR__ . '/models/LearningSheet.php';
require_once __DIR__ . '/models/Quiz.php';
require_once __DIR__ . '/models/QuizQuestion.php';
require_once __DIR__ . '/models/QuizAttempt.php';
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/services/DashboardService.php';
require_once __DIR__ . '/services/FileUploadService.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/controllers/LearningController.php';
require_once __DIR__ . '/controllers/LearningSheetController.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Middleware\RoleMiddleware;
use EnriKlassroom\Services\DashboardService;
use EnriKlassroom\Controllers\LearningController;
use EnriKlassroom\Controllers\LearningSheetController;
use EnriKlassroom\Models\LearningCategory;
use EnriKlassroom\Models\LearningModule;

RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

// Handle module creation/edit post
if (isset($_POST['action']) && $_POST['action'] === 'save_module') {
    LearningController::save();
}

// Handle module delete
if (isset($_POST['action']) && $_POST['action'] === 'delete_module') {
    $modId = (int)($_POST['module_id'] ?? 0);
    LearningController::delete($modId);
}

// Handle sheet upload
if (isset($_POST['action']) && $_POST['action'] === 'upload_sheet') {
    LearningSheetController::upload();
}

// Handle sheet delete
if (isset($_POST['action']) && $_POST['action'] === 'delete_sheet') {
    $sheetId = (int)($_POST['sheet_id'] ?? 0);
    LearningSheetController::delete($sheetId);
}

$user = Auth::user();
$data = DashboardService::getTeacherData(Auth::id());
$categories = LearningCategory::all();
$editingModule = isset($_GET['edit_module']) ? LearningModule::findById((int)$_GET['edit_module']) : null;
$returnTo = (isset($_GET['return_to']) && $_GET['return_to'] === 'admin-dashboard.php' && Auth::isAdmin()) ? 'admin-dashboard.php' : 'teacher-dashboard.php';

$pageTitle = 'Teacher Educational Dashboard';
$activePage = 'dashboard';
$layoutMode = 'dashboard';
$dashNav = 'teacher';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Dashboard Header -->
<div class="dash-page-head">
    <div>
        <span class="badge badge-success">EDUCATOR &amp; INSTRUCTOR PORTAL</span>
        <h1>Faculty Workspace &bull; <?= Response::e($user['full_name']) ?></h1>
        <p>Manage learning modules, review student assessment analytics, and author educational quizzes.</p>
    </div>
    <div class="flex-wrap-gap">
        <a class="btn btn-primary" href="<?= Response::url('quiz-management.php') ?>">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            <span>Quiz Authoring Studio</span>
        </a>
        <a class="btn btn-secondary" href="#moduleForm">
            <span>+ New Module</span>
        </a>
    </div>
</div>

<!-- Telemetry Stat Cards -->
<div class="grid-4 mb-8">
    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-label">Curriculum Modules</span>
            <span class="stat-icon" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
        </div>
        <div class="stat-value"><?= $data['total_modules'] ?></div>
    </div>

    <div class="stat-card stat-card-info">
        <div class="stat-card-top">
            <span class="stat-label">Digital Worksheets</span>
            <span class="stat-icon stat-icon-info" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-info"><?= $data['total_sheets'] ?></div>
    </div>

    <div class="stat-card stat-card-warning">
        <div class="stat-card-top">
            <span class="stat-label">Published Quizzes</span>
            <span class="stat-icon stat-icon-warning" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-primary"><?= $data['total_quizzes'] ?></div>
    </div>

    <div class="stat-card stat-card-success">
        <div class="stat-card-top">
            <span class="stat-label">Class Overall Pass Rate</span>
            <span class="stat-icon stat-icon-success" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-success"><?= $data['overall_pass_rate'] ?>%</div>
    </div>
</div>

<!-- Student Assessment Activity & Topic Mastery -->
<div class="grid-2 mb-8">
    <!-- Recent Student Submissions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Student Submissions</h3>
            <span class="badge badge-primary"><?= $data['total_attempts'] ?> Completed</span>
        </div>

        <?php if (empty($data['recent_attempts'])): ?>
            <div class="empty-state">No student quiz submissions recorded yet.</div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Quiz</th>
                            <th>Score</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['recent_attempts'] as $att): ?>
                            <tr>
                                <td>
                                    <strong><?= Response::e($att['full_name']) ?></strong>
                                    <div class="text-xs text-muted"><?= Response::e($att['email']) ?></div>
                                </td>
                                <td><?= Response::e($att['quiz_title']) ?></td>
                                <td>
                                    <strong><?= (int)$att['score'] ?> / <?= (int)$att['total_points'] ?></strong>
                                    <div class="text-xs text-muted"><?= (float)$att['percentage'] ?>%</div>
                                </td>
                                <td>
                                    <?php if ((float)$att['percentage'] >= (int)$att['passing_score']): ?>
                                        <span class="badge badge-success">Passed</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Failed</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a class="btn btn-secondary btn-sm" href="<?= Response::url('quiz-review.php?attempt_id=' . (int)$att['attempt_id']) ?>">
                                        Audit &rarr;
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Topic Mastery Aggregates -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Curriculum Topic Summary</h3>
            <span class="badge badge-primary">Passing: 70%</span>
        </div>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Curriculum Topic</th>
                        <th>Attempts</th>
                        <th>Class Avg</th>
                        <th>Passed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['topic_stats'] as $ts): ?>
                        <tr>
                            <td><strong><?= Response::e($ts['category_name']) ?></strong></td>
                            <td><?= (int)$ts['total_attempts'] ?></td>
                            <td>
                                <strong><?= $ts['avg_score'] ? round((float)$ts['avg_score'], 1) : 0 ?>%</strong>
                            </td>
                            <td>
                                <span class="badge badge-<?= ((int)($ts['passed_count'] ?? 0) > 0) ? 'success' : 'gray' ?>">
                                    <?= (int)($ts['passed_count'] ?? 0) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Curriculum Modules Management Table (Full CRUD: Create, Read, Update, Delete) -->
<div class="card mb-8" id="moduleManager">
    <div class="card-header">
        <div>
            <h3 class="card-title">Curriculum Modules Management (CRUD)</h3>
            <p class="text-xs text-muted mt-1">View, edit, or remove learning modules across all 8 SHS ICT curriculum categories.</p>
        </div>
        <div class="flex-wrap-gap">
            <span class="badge badge-primary"><?= count($data['modules']) ?> Modules</span>
            <a class="btn btn-primary btn-sm" href="<?= Response::url('teacher-dashboard.php#moduleForm') ?>">+ New Module</a>
        </div>
    </div>

    <?php if (empty($data['modules'])): ?>
        <div class="empty-state">No learning modules found. Use the form below to author your first curriculum module.</div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Module Title &amp; Slug</th>
                        <th>Category</th>
                        <th>Level &amp; Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['modules'] as $mod): ?>
                        <tr>
                            <td>
                                <strong><?= Response::e($mod['title']) ?></strong>
                                <div class="font-mono text-xs text-muted">/<?= Response::e($mod['slug']) ?></div>
                            </td>
                            <td>
                                <span class="badge badge-primary"><?= Response::e($mod['category_name']) ?></span>
                            </td>
                            <td>
                                <span class="badge badge-<?= $mod['difficulty_level'] === 'Beginner' ? 'success' : 'warning' ?>">
                                    <?= Response::e($mod['difficulty_level']) ?>
                                </span>
                                <span class="text-xs text-muted" style="margin-left: 0.25rem;"><?= Response::e($mod['estimated_duration']) ?></span>
                            </td>
                            <td>
                                <?php if ($mod['publication_status'] === 'published'): ?>
                                    <span class="badge badge-success">Published</span>
                                <?php elseif ($mod['publication_status'] === 'draft'): ?>
                                    <span class="badge badge-warning">Draft</span>
                                <?php else: ?>
                                    <span class="badge badge-gray">Archived</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="flex-wrap-gap" style="gap: 0.4rem;">
                                    <a class="btn btn-secondary btn-sm" href="<?= Response::url('learning-module.php?id=' . (int)$mod['module_id']) ?>" title="View Lesson">
                                        View
                                    </a>
                                    <a class="btn btn-secondary btn-sm" href="<?= Response::url('teacher-dashboard.php?edit_module=' . (int)$mod['module_id'] . '#moduleForm') ?>" title="Edit Module">
                                        Edit
                                    </a>
                                    <form action="<?= Response::url('teacher-dashboard.php') ?>" method="POST" class="inline-form">
                                        <?= CSRF::field() ?>
                                        <input type="hidden" name="action" value="delete_module">
                                        <input type="hidden" name="module_id" value="<?= (int)$mod['module_id'] ?>">
                                        <input type="hidden" name="redirect_to" value="teacher-dashboard.php">
                                        <button class="btn btn-danger btn-sm" type="submit" aria-label="Remove module <?= Response::e($mod['title']) ?>" data-confirm="Are you sure you want to remove the module &quot;<?= Response::e($mod['title']) ?>&quot;?">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Author or Edit Learning Module Form -->
<div class="card card-lg mb-8" id="moduleForm">
    <div class="card-header">
        <div>
            <h3 class="card-title"><?= $editingModule ? 'Edit Educational Module: ' . Response::e($editingModule['title']) : 'Author &amp; Publish Educational Module' ?></h3>
            <?php if ($editingModule): ?>
                <p class="text-xs text-muted mt-1">Updating Module ID #<?= (int)$editingModule['module_id'] ?> (&bull; Slug: <?= Response::e($editingModule['slug']) ?>)</p>
            <?php endif; ?>
        </div>
        <div class="flex-wrap-gap">
            <?php if ($editingModule): ?>
                <a class="btn btn-secondary btn-sm" href="<?= Response::url($returnTo === 'admin-dashboard.php' ? 'teacher-dashboard.php?return_to=admin-dashboard.php#moduleForm' : 'teacher-dashboard.php#moduleForm') ?>">Cancel Edit / + Create New</a>
            <?php endif; ?>
            <span class="badge badge-gray">Markdown Supported</span>
        </div>
    </div>

    <form action="<?= Response::url('teacher-dashboard.php') ?>" method="POST">
        <?= CSRF::field() ?>
        <input type="hidden" name="action" value="save_module">
        <input type="hidden" name="redirect_to" value="<?= Response::e($returnTo) ?>">
        <?php if ($editingModule): ?>
            <input type="hidden" name="module_id" value="<?= (int)$editingModule['module_id'] ?>">
            <input type="hidden" name="slug" value="<?= Response::e($editingModule['slug']) ?>">
        <?php endif; ?>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label" for="mod_title">Module Title *</label>
                <input class="form-control" type="text" id="mod_title" name="title" required value="<?= Response::e($editingModule['title'] ?? '') ?>" placeholder="e.g. Introduction to Computer Architecture">
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id">Curriculum Category *</label>
                <select class="form-control" id="category_id" name="category_id" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['category_id'] ?>" <?= ($editingModule && (int)$editingModule['category_id'] === (int)$cat['category_id']) ? 'selected' : '' ?>>
                            <?= Response::e($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid-3">
            <div class="form-group">
                <label class="form-label" for="difficulty_level">Difficulty Level *</label>
                <select class="form-control" id="difficulty_level" name="difficulty_level">
                    <?php $currDiff = $editingModule['difficulty_level'] ?? 'Beginner'; ?>
                    <option value="Beginner" <?= $currDiff === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                    <option value="Intermediate" <?= $currDiff === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                    <option value="Advanced" <?= $currDiff === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="estimated_duration">Estimated Reading Duration *</label>
                <input class="form-control" type="text" id="estimated_duration" name="estimated_duration" value="<?= Response::e($editingModule['estimated_duration'] ?? '15-20 mins') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="publication_status">Status *</label>
                <select class="form-control" id="publication_status" name="publication_status">
                    <?php $currStatus = $editingModule['publication_status'] ?? 'published'; ?>
                    <option value="published" <?= $currStatus === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $currStatus === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="archived" <?= $currStatus === 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="mod_desc">Short Module Description *</label>
            <textarea class="form-control" id="mod_desc" name="description" rows="2" required placeholder="Concise summary shown on module cards..."><?= Response::e($editingModule['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="learning_objectives">Key Learning Objectives (One per line) *</label>
            <textarea class="form-control" id="learning_objectives" name="learning_objectives" rows="3" required placeholder="1. Identify core PC parts...&#10;2. Explain RAM volatile nature..."><?= Response::e($editingModule['learning_objectives'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="mod_content">Structured Lesson Content (Markdown or HTML supported) *</label>
            <textarea class="form-control" id="mod_content" name="content" rows="8" required placeholder="## Lesson Introduction&#10;&#10;Detailed explanations and examples..."><?= Response::e($editingModule['content'] ?? '') ?></textarea>
        </div>

        <div class="flex-wrap-gap">
            <button class="btn btn-primary" type="submit">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <span><?= $editingModule ? 'Save Module Changes' : 'Publish Module to Curriculum' ?></span>
            </button>
            <?php if ($editingModule): ?>
                <a class="btn btn-secondary" href="<?= Response::url($returnTo === 'admin-dashboard.php' ? 'admin-dashboard.php#adminModuleManager' : 'teacher-dashboard.php#moduleManager') ?>">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Upload Digital Learning Sheet Form -->
<div class="card card-lg" id="uploadForm">
    <div class="card-header">
        <h3 class="card-title">Upload Protected Digital Learning Sheet</h3>
        <span class="badge badge-gray">Max 15 MB</span>
    </div>

    <form action="<?= Response::url('teacher-dashboard.php') ?>" method="POST" enctype="multipart/form-data">
        <?= CSRF::field() ?>
        <input type="hidden" name="action" value="upload_sheet">

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label" for="sheet_title">Worksheet Title *</label>
                <input class="form-control" type="text" id="sheet_title" name="title" required placeholder="e.g. CPU Socket &amp; Heatsink Lab Guide">
            </div>

            <div class="form-group">
                <label class="form-label" for="sheet_cat">Curriculum Category *</label>
                <select class="form-control" id="sheet_cat" name="category_id" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['category_id'] ?>"><?= Response::e($cat['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="sheet_desc">Description &amp; Instructions *</label>
            <textarea class="form-control" id="sheet_desc" name="description" rows="2" required placeholder="Guide students on how to use this worksheet..."></textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="sheet_file">Select Document (PDF, DOCX, PPTX, TXT - Max 15MB) *</label>
            <input class="form-control" type="file" id="sheet_file" name="sheet_file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.zip">
        </div>

        <button class="btn btn-primary" type="submit">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            <span>Upload &amp; Secure Learning Sheet</span>
        </button>
    </form>
</div>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
