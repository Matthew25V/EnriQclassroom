<?php
/**
 * User Login Page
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
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/middleware/RateLimiter.php';
require_once __DIR__ . '/controllers/AuthController.php';

use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Core\Auth;
use EnriKlassroom\Controllers\AuthController;

// If already logged in, redirect
if (Auth::check()) {
    Response::redirect('dashboard.php');
}

// Process login post
AuthController::login();

$pageTitle = 'Sign In';
$activePage = 'login';
$showDemoCreds = (env('APP_ENV', 'production') === 'development') && (env('APP_DEBUG', false) === true);

require __DIR__ . '/views/layouts/header.php';
?>

<section class="auth-split">
    <!-- Desktop Brand & Pedagogical Context Column -->
    <aside class="auth-aside" aria-label="Platform highlights">
        <div>
            <span class="badge badge-dark-accent mb-4">SHS ICT LITERACY PORTAL</span>
            <h2>Continue Your ICT Learning Journey</h2>
            <p>
                Access structured Senior High School ICT curriculum modules, complete automated formative assessments, review personalized remedial guidance, and assemble PC hardware in 3D.
            </p>

            <div class="auth-feature-cards">
                <div class="auth-feature-card">
                    <div class="auth-feature-icon" aria-hidden="true">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div class="auth-feature-body">
                        <span class="auth-feature-title">Automated Formative Grading</span>
                        <span class="auth-feature-sub">Instant server-side quiz evaluation with 70% mastery benchmarking and remedial feedback.</span>
                    </div>
                </div>

                <div class="auth-feature-card">
                    <div class="auth-feature-icon" aria-hidden="true">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </div>
                    <div class="auth-feature-body">
                        <span class="auth-feature-title">Role-Based Workspace Dashboards</span>
                        <span class="auth-feature-sub">Dedicated portals for SHS Students, ICT Educators (Module &amp; Quiz CRUD), and System Admins.</span>
                    </div>
                </div>

                <div class="auth-feature-card">
                    <div class="auth-feature-icon" aria-hidden="true">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    <div class="auth-feature-body">
                        <span class="auth-feature-title">Interactive 3D WebGL Hardware Lab</span>
                        <span class="auth-feature-sub">15-step guided PC assembly workbench with live UEFI BIOS POST diagnostics.</span>
                    </div>
                </div>
            </div>

            <div class="auth-stats-strip" aria-label="Platform capabilities summary">
                <div class="auth-stat-box">
                    <span class="auth-stat-val">8</span>
                    <span class="auth-stat-lbl">ICT Tracks</span>
                </div>
                <div class="auth-stat-box">
                    <span class="auth-stat-val">3D</span>
                    <span class="auth-stat-lbl">WebGL PC Lab</span>
                </div>
                <div class="auth-stat-box">
                    <span class="auth-stat-val">24/7</span>
                    <span class="auth-stat-lbl">Study Assistant</span>
                </div>
            </div>
        </div>

        <div class="auth-aside-footer">
            <span>EnriQclassroom &bull; Kurt Matthew Mangaoang &bull; Group 2</span>
            <span class="auth-aside-status">
                <span class="auth-status-dot" aria-hidden="true"></span>
                <span>Portal Online</span>
            </span>
        </div>
    </aside>

    <!-- Login Card -->
    <div class="auth-card">
        <div>
            <!-- Segmented Mode Switcher Tabs -->
            <nav class="auth-mode-tabs" aria-label="Authentication mode switcher">
                <a href="<?= Response::url('login.php') ?>" class="auth-mode-tab active" aria-current="page">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    <span>Sign In</span>
                </a>
                <a href="<?= Response::url('register.php') ?>" class="auth-mode-tab">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    <span>Student Sign Up</span>
                </a>
            </nav>

            <div class="auth-header">
                <span class="brand-badge brand-badge-lg" style="margin-inline: auto;">EQ</span>
                <h1>Welcome Back</h1>
                <p>Sign in to your EnriQclassroom learning account</p>
            </div>

            <form action="<?= Response::url('login.php') ?>" method="POST" id="loginForm">
                <?= CSRF::field() ?>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <div class="input-icon-wrap">
                        <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input class="form-control" type="email" id="email" name="email" required autofocus placeholder="name@school.edu.ph" autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-icon-wrap has-trailing-btn password-input-wrap">
                        <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input class="form-control" type="password" id="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
                        <button type="button" class="password-toggle-btn" id="togglePasswordBtn" onclick="togglePasswordVisibility('password', 'eyeIcon')" aria-label="Toggle password visibility" title="Show/Hide Password">
                            <svg class="icon-sm" id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button class="btn btn-primary btn-block mt-2" type="submit">
                    <span>Sign In to Workspace</span>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>

            <?php if ($showDemoCreds): ?>
            <div class="auth-divider">Quick Demo Access</div>

            <!-- Quick Test Credentials Aligned Flexbox Widget (Dev + Debug Only) -->
            <div class="quick-creds-card" aria-label="Demo and test account credentials">
                <div class="quick-creds-header">
                    <div class="quick-creds-title">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <span>Quick Test Credentials</span>
                    </div>
                    <span class="quick-creds-badge">1-CLICK AUTO-FILL</span>
                </div>

                <p class="quick-creds-desc">Click any role below to instantly populate verified demo credentials:</p>

                <div class="quick-creds-table" role="table" aria-label="Demo accounts table">
                    <!-- Desktop / Tablet Table Header (Flex Row) -->
                    <div class="quick-creds-thead" role="row" aria-hidden="true">
                        <span class="col-role">Role</span>
                        <span class="col-account">Account Email</span>
                        <span class="col-pass">Password</span>
                        <span class="col-action">Auto-Fill</span>
                    </div>

                    <!-- Admin Account -->
                    <button type="button" class="quick-cred-item" id="cred-admin" onclick="fillCredentials('admin@test.com', 'Admin@123', 'admin')" title="Auto-fill Administrator account" role="row">
                        <div class="col-role">
                            <span class="role-badge role-badge-admin">🛡️ Admin</span>
                        </div>
                        <div class="col-account">
                            <span class="account-email">admin@test.com</span>
                            <span class="account-label">System Administrator</span>
                        </div>
                        <div class="col-pass">
                            <span class="pass-chip">Admin@123</span>
                        </div>
                        <div class="col-action">
                            <span class="fill-btn" id="btn-fill-admin">⚡ Fill</span>
                        </div>
                    </button>

                    <!-- Teacher Account -->
                    <button type="button" class="quick-cred-item" id="cred-teacher" onclick="fillCredentials('teacher@enriklassroom.local', 'Teacher@123', 'teacher')" title="Auto-fill Teacher account" role="row">
                        <div class="col-role">
                            <span class="role-badge role-badge-teacher">👩‍🏫 Teacher</span>
                        </div>
                        <div class="col-account">
                            <span class="account-email">teacher@enriklassroom.local</span>
                            <span class="account-label">ICT Educator / Faculty</span>
                        </div>
                        <div class="col-pass">
                            <span class="pass-chip">Teacher@123</span>
                        </div>
                        <div class="col-action">
                            <span class="fill-btn" id="btn-fill-teacher">⚡ Fill</span>
                        </div>
                    </button>

                    <!-- Student Account -->
                    <button type="button" class="quick-cred-item" id="cred-student" onclick="fillCredentials('student@enriklassroom.local', 'Student@123', 'student')" title="Auto-fill Student account" role="row">
                        <div class="col-role">
                            <span class="role-badge role-badge-student">👨‍🎓 Student</span>
                        </div>
                        <div class="col-account">
                            <span class="account-email">student@enriklassroom.local</span>
                            <span class="account-label">SHS Grade 11 Learner</span>
                        </div>
                        <div class="col-pass">
                            <span class="pass-chip">Student@123</span>
                        </div>
                        <div class="col-action">
                            <span class="fill-btn" id="btn-fill-student">⚡ Fill</span>
                        </div>
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <script>
        function togglePasswordVisibility(inputId, iconId) {
            var passInput = document.getElementById(inputId || 'password');
            var eyeIcon = document.getElementById(iconId || 'eyeIcon');
            if (!passInput) return;
            if (passInput.type === 'password') {
                passInput.type = 'text';
                if (eyeIcon) {
                    eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
                }
            } else {
                passInput.type = 'password';
                if (eyeIcon) {
                    eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
                }
            }
        }
        <?php if ($showDemoCreds): ?>

        function fillCredentials(email, pass, roleKey) {
            var emailInput = document.getElementById('email');
            var passInput = document.getElementById('password');
            if (emailInput && passInput) {
                emailInput.value = email;
                passInput.value = pass;
                emailInput.focus();

                // Highlight active row & update action button state
                ['admin', 'teacher', 'student'].forEach(function(r) {
                    var el = document.getElementById('cred-' + r);
                    var btn = document.getElementById('btn-fill-' + r);
                    var isTarget = (r === roleKey);
                    if (el) el.classList.toggle('active', isTarget);
                    if (btn) btn.textContent = isTarget ? '✓ Ready' : '⚡ Fill';
                });

                // Visual pulse on inputs
                emailInput.style.borderColor = '#f56642';
                passInput.style.borderColor = '#f56642';
                emailInput.style.boxShadow = '0 0 0 3px rgba(245, 102, 66, 0.25)';
                passInput.style.boxShadow = '0 0 0 3px rgba(245, 102, 66, 0.25)';
                setTimeout(function() {
                    emailInput.style.borderColor = '';
                    passInput.style.borderColor = '';
                    emailInput.style.boxShadow = '';
                    passInput.style.boxShadow = '';
                }, 700);
            }
        }
        <?php endif; ?>
        </script>

        <div class="auth-footer">
            Senior High School Student?
            <a href="<?= Response::url('register.php') ?>" style="font-weight: 700; color: var(--royal);">Create free learner account</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
