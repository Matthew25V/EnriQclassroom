<?php
/**
 * Administrator Dashboard & Operations Console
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
require_once __DIR__ . '/models/QuizAttempt.php';
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/services/DashboardService.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/LearningController.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Middleware\RoleMiddleware;
use EnriKlassroom\Services\DashboardService;
use EnriKlassroom\Controllers\AdminController;
use EnriKlassroom\Controllers\LearningController;

RoleMiddleware::handle('shs_admin');

// Process status update post
if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
    AdminController::updateStatus();
}

// Process role update post
if (isset($_POST['action']) && $_POST['action'] === 'update_role') {
    AdminController::updateRole();
}

// Process module removal post
if (isset($_POST['action']) && $_POST['action'] === 'delete_module') {
    $modId = (int)($_POST['module_id'] ?? 0);
    LearningController::delete($modId);
}

$user = Auth::user();
$data = DashboardService::getAdminData();

$pageTitle = 'Master Administration Console';
$activePage = 'dashboard';
$layoutMode = 'dashboard';
$dashNav = 'admin';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Dashboard Header -->
<div class="dash-page-head">
    <div>
        <span class="badge badge-danger">PLATFORM ADMINISTRATION</span>
        <h1>Master Administrator Console</h1>
        <p>System supervision, account governance, security auditing, and rate limit telemetry.</p>
    </div>
    <div class="flex-wrap-gap">
        <a class="btn btn-secondary" href="<?= Response::url('teacher-dashboard.php') ?>">
            Go to Faculty View &rarr;
        </a>
    </div>
</div>

<!-- Telemetry Stat Cards -->
<div class="grid-4 mb-8">
    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-label">Registered Students</span>
            <span class="stat-icon" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-primary"><?= $data['user_counts']['shs_student'] ?></div>
    </div>

    <div class="stat-card stat-card-info">
        <div class="stat-card-top">
            <span class="stat-label">Faculty Teachers</span>
            <span class="stat-icon stat-icon-info" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-info"><?= $data['user_counts']['ict_teacher'] ?></div>
    </div>

    <div class="stat-card stat-card-success">
        <div class="stat-card-top">
            <span class="stat-label">Curriculum Resources</span>
            <span class="stat-icon stat-icon-success" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-success"><?= $data['total_modules'] + $data['total_sheets'] + $data['total_quizzes'] ?></div>
    </div>

    <div class="stat-card stat-card-warning">
        <div class="stat-card-top">
            <span class="stat-label">24h Rate Limit Hits</span>
            <span class="stat-icon stat-icon-warning" aria-hidden="true">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </span>
        </div>
        <div class="stat-value stat-value-warning"><?= $data['rate_limit_events'] ?></div>
    </div>
</div>

<!-- User Governance & Account Management Table -->
<div class="card mb-8">
    <div class="card-header">
        <h3 class="card-title">User Account Governance</h3>
        <span class="badge badge-primary"><?= count($data['users']) ?> Accounts Total</span>
    </div>

    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>User Name &amp; Email</th>
                    <th>Role</th>
                    <th>Grade / Section</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['users'] as $u): ?>
                    <tr>
                        <td>
                            <strong><?= Response::e($u['full_name']) ?></strong>
                            <div class="text-xs text-muted"><?= Response::e($u['email']) ?></div>
                        </td>
                        <td>
                            <form action="<?= Response::url('admin-dashboard.php') ?>" method="POST" class="inline-form">
                                <?= CSRF::field() ?>
                                <input type="hidden" name="action" value="update_role">
                                <input type="hidden" name="user_id" value="<?= (int)$u['user_id'] ?>">
                                <select class="form-control form-control-sm" name="role_id" aria-label="Change role for <?= Response::e($u['full_name']) ?>" onchange="this.form.submit()">
                                    <option value="1" <?= (int)$u['role_id'] === 1 ? 'selected' : '' ?>>Student</option>
                                    <option value="2" <?= (int)$u['role_id'] === 2 ? 'selected' : '' ?>>Teacher</option>
                                    <option value="3" <?= (int)$u['role_id'] === 3 ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <?= Response::e($u['grade_level'] ?? 'N/A') ?>
                            <span class="text-xs text-muted">(<?= Response::e($u['section'] ?? '-') ?>)</span>
                        </td>
                        <td>
                            <?php if ($u['account_status'] === 'active'): ?>
                                <span class="badge badge-success">Active</span>
                            <?php elseif ($u['account_status'] === 'inactive'): ?>
                                <span class="badge badge-gray">Inactive</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Suspended</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="<?= Response::url('admin-dashboard.php') ?>" method="POST" class="inline-form">
                                <?= CSRF::field() ?>
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="user_id" value="<?= (int)$u['user_id'] ?>">

                                <?php if ($u['account_status'] === 'active'): ?>
                                    <input type="hidden" name="status" value="suspended">
                                    <button class="btn btn-secondary btn-sm" type="submit" data-confirm="Suspend this user account?">
                                        Suspend
                                    </button>
                                <?php else: ?>
                                    <input type="hidden" name="status" value="active">
                                    <button class="btn btn-primary btn-sm" type="submit">
                                        Activate
                                    </button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Curriculum Modules Management Table (Full CRUD for Admin) -->
<div class="card mb-8" id="adminModuleManager">
    <div class="card-header">
        <div>
            <h3 class="card-title">Curriculum Modules Governance (CRUD)</h3>
            <p class="text-xs text-muted mt-1">Create, inspect, edit, or remove learning modules across the platform.</p>
        </div>
        <div class="flex-wrap-gap">
            <span class="badge badge-primary"><?= count($data['modules']) ?> Modules</span>
            <a class="btn btn-primary btn-sm" href="<?= Response::url('teacher-dashboard.php?return_to=admin-dashboard.php#moduleForm') ?>">+ New Module</a>
        </div>
    </div>

    <?php if (empty($data['modules'])): ?>
        <div class="empty-state">No learning modules currently in the database.</div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Module Title &amp; Slug</th>
                        <th>Category</th>
                        <th>Difficulty</th>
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
                                    <a class="btn btn-secondary btn-sm" href="<?= Response::url('learning-module.php?id=' . (int)$mod['module_id']) ?>">
                                        View
                                    </a>
                                    <a class="btn btn-secondary btn-sm" href="<?= Response::url('teacher-dashboard.php?edit_module=' . (int)$mod['module_id'] . '&return_to=admin-dashboard.php#moduleForm') ?>">
                                        Edit
                                    </a>
                                    <form action="<?= Response::url('admin-dashboard.php') ?>" method="POST" class="inline-form">
                                        <?= CSRF::field() ?>
                                        <input type="hidden" name="action" value="delete_module">
                                        <input type="hidden" name="module_id" value="<?= (int)$mod['module_id'] ?>">
                                        <input type="hidden" name="redirect_to" value="admin-dashboard.php">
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

<!-- Security Logs & Rate Limits -->
<div class="grid-2">
    <!-- Recent Audit Logs -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Security &amp; Audit Trail</h3>
            <span class="badge badge-primary">Last 25 Events</span>
        </div>

        <div class="overflow-x-auto table-scroll-y">
            <table class="table">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['recent_logs'] as $log): ?>
                        <tr>
                            <td>
                                <span class="badge badge-gray">
                                    <?= Response::e($log['action']) ?>
                                </span>
                            </td>
                            <td class="text-sm"><?= Response::e($log['description']) ?></td>
                            <td class="font-mono text-xs"><?= Response::e($log['ip_address']) ?></td>
                            <td class="text-xs text-muted" style="white-space: nowrap;">
                                <?= date('M d, H:i', strtotime($log['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Database-Backed Rate Limits Monitor -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Rate Limiting Activity (24h)</h3>
            <span class="badge badge-warning"><?= $data['rate_limit_ips'] ?> Unique IPs</span>
        </div>

        <div class="overflow-x-auto table-scroll-y">
            <table class="table">
                <thead>
                    <tr>
                        <th>IP Address</th>
                        <th>Endpoint</th>
                        <th>Hits</th>
                        <th>Window Started</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['rate_limit_samples'])): ?>
                        <tr>
                            <td colspan="4" class="empty-state">
                                No rate limit events recorded in the last 24 hours.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['rate_limit_samples'] as $rl): ?>
                            <tr>
                                <td class="font-mono text-xs"><?= Response::e($rl['ip_address']) ?></td>
                                <td><span class="badge badge-primary"><?= Response::e($rl['endpoint']) ?></span></td>
                                <td><strong><?= (int)$rl['request_count'] ?></strong></td>
                                <td class="text-xs text-muted"><?= date('h:i:s A', (int)$rl['window_start']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
