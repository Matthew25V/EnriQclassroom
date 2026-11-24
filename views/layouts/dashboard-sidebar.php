<?php
/**
 * Role-Based Responsive Dashboard Sidebar Partial
 */

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;

$dashNav = $dashNav ?? 'overview';
$dashUser = Auth::user();
$dashRole = Auth::role() ?? 'shs_student';

$roleLabels = [
    'shs_admin'   => 'Administrator',
    'ict_teacher' => 'ICT Educator',
    'shs_student' => 'SHS Learner',
];
$roleLabel = $roleLabels[$dashRole] ?? 'Member';

$fullName = $dashUser['full_name'] ?? 'EnriQclassroom User';
$nameParts = preg_split('/\s+/', trim($fullName)) ?: ['EQ'];
$initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
?>
<div class="dash-backdrop" id="dashBackdrop" aria-hidden="true"></div>

<aside class="dash-sidebar" id="dashSidebar" aria-label="Workspace navigation">
    <div class="dash-sidebar-header">
        <a class="brand-link" href="<?= Response::url('') ?>" aria-label="EnriQclassroom Home" title="EnriQclassroom Home">
            <span class="brand-badge">EQ</span>
            <span class="brand-text">
                Enri<span>Q</span>classroom
                <small class="brand-sub"><?= Response::e(strtoupper($roleLabel)) ?> PORTAL</small>
            </span>
        </a>
        <button class="dash-sidebar-close" id="dashSidebarClose" type="button" aria-label="Close workspace navigation">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
    </div>

    <nav class="dash-sidebar-nav">
        <div>
            <div class="dash-nav-section-label">Workspace</div>
            <ul class="dash-nav-list">
                <?php if ($dashRole === 'shs_admin'): ?>
                    <li>
                        <a class="sidebar-link <?= $dashNav === 'admin' ? 'active' : '' ?>" href="<?= Response::url('admin-dashboard.php') ?>" title="Admin Console" <?= $dashNav === 'admin' ? 'aria-current="page"' : '' ?>>
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            <span>Admin Console</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link <?= $dashNav === 'teacher' ? 'active' : '' ?>" href="<?= Response::url('teacher-dashboard.php') ?>" title="Faculty Workspace" <?= $dashNav === 'teacher' ? 'aria-current="page"' : '' ?>>
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            <span>Faculty Workspace</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link" href="<?= Response::url('admin-dashboard.php#adminModuleManager') ?>" title="Manage Modules (CRUD)">
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            <span>Manage Modules</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link <?= $dashNav === 'quiz-studio' ? 'active' : '' ?>" href="<?= Response::url('quiz-management.php') ?>" title="Quiz Authoring Studio" <?= $dashNav === 'quiz-studio' ? 'aria-current="page"' : '' ?>>
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            <span>Quiz Authoring Studio</span>
                        </a>
                    </li>
                <?php elseif ($dashRole === 'ict_teacher'): ?>
                    <li>
                        <a class="sidebar-link <?= $dashNav === 'teacher' ? 'active' : '' ?>" href="<?= Response::url('teacher-dashboard.php') ?>" title="Faculty Overview" <?= $dashNav === 'teacher' ? 'aria-current="page"' : '' ?>>
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            <span>Faculty Overview</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link" href="<?= Response::url('teacher-dashboard.php#moduleManager') ?>" title="Manage Modules (CRUD)">
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            <span>Manage Modules</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link <?= $dashNav === 'quiz-studio' ? 'active' : '' ?>" href="<?= Response::url('quiz-management.php') ?>" title="Quiz Authoring Studio" <?= $dashNav === 'quiz-studio' ? 'aria-current="page"' : '' ?>>
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            <span>Quiz Authoring Studio</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link" href="<?= Response::url('teacher-dashboard.php#moduleForm') ?>" title="Publish Module">
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                            <span>Publish Module</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link" href="<?= Response::url('teacher-dashboard.php#uploadForm') ?>" title="Upload Worksheet">
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            <span>Upload Worksheet</span>
                        </a>
                    </li>
                <?php else: ?>
                    <li>
                        <a class="sidebar-link <?= $dashNav === 'student' ? 'active' : '' ?>" href="<?= Response::url('student-dashboard.php') ?>" title="Learning Dashboard" <?= $dashNav === 'student' ? 'aria-current="page"' : '' ?>>
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            <span>Learning Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link <?= $dashNav === 'ict-hub' ? 'active' : '' ?>" href="<?= Response::url('ict-literacy-hub.php') ?>" title="ICT Literacy Learning Hub" <?= $dashNav === 'ict-hub' ? 'aria-current="page"' : '' ?>>
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            <span>ICT Literacy Hub</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <div>
            <div class="dash-nav-section-label">Curriculum &amp; Labs</div>
            <ul class="dash-nav-list">
                <?php if ($dashRole !== 'shs_student'): ?>
                    <li>
                        <a class="sidebar-link <?= $dashNav === 'ict-hub' ? 'active' : '' ?>" href="<?= Response::url('ict-literacy-hub.php') ?>" title="ICT Literacy Learning Hub" <?= $dashNav === 'ict-hub' ? 'aria-current="page"' : '' ?>>
                            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            <span>ICT Literacy Hub</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a class="sidebar-link" href="<?= Response::url('learning-hub.php') ?>" title="Learning Hub">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <span>Learning Hub</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="<?= Response::url('learning-sheets.php') ?>" title="Digital Sheets">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <span>Digital Sheets</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="<?= Response::url('hardware-simulation-hub.php') ?>" title="3D Hardware Lab">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/></svg>
                        <span>3D Hardware Lab</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="<?= Response::url('interactive-activities.php') ?>" title="Interactive Activities">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        <span>Interactive Activities</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="<?= Response::url('knowledge-library.php') ?>" title="Knowledge Base">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <span>Knowledge Base</span>
                    </a>
                </li>
                <li>
                    <a class="sidebar-link" href="<?= Response::url('ai-assistant.php') ?>" title="Learning Assistant">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <span>Learning Assistant</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="dash-sidebar-footer">
        <div class="dash-user-card" title="<?= Response::e($fullName . ' (' . $roleLabel . ')') ?>">
            <span class="dash-user-avatar" aria-hidden="true"><?= Response::e($initials) ?></span>
            <div class="dash-user-meta">
                <span class="dash-user-name"><?= Response::e($fullName) ?></span>
                <span class="dash-user-role"><?= Response::e($roleLabel) ?></span>
            </div>
        </div>
        <form action="<?= Response::url('logout.php') ?>" method="POST" style="margin: 0;">
            <?= CSRF::field() ?>
            <button class="btn btn-dark btn-sm btn-block" type="submit" title="Sign Out">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>

<!-- Sticky Mobile Bottom Quick-Navigation Bar for Dashboards (< 1024px) -->
<nav class="mobile-sticky-bar" aria-label="Mobile workspace navigation">
    <a class="mobile-sticky-item active" href="<?= Response::url('dashboard.php') ?>">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>Dashboard</span>
    </a>
    <a class="mobile-sticky-item" href="<?= Response::url('learning-hub.php') ?>">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        <span>Learning</span>
    </a>
    <a class="mobile-sticky-item" href="<?= Response::url('hardware-simulation-hub.php') ?>">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/></svg>
        <span>3D Lab</span>
    </a>
    <a class="mobile-sticky-item" href="<?= Response::url('ai-assistant.php') ?>">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span>Assistant</span>
    </a>
    <button class="mobile-sticky-item mobile-sticky-trigger" type="button" data-dash-menu-trigger aria-label="Toggle workspace sidebar menu">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        <span>Menu</span>
    </button>
</nav>
