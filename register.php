<?php
/**
 * Student Registration Page
 * STRICT REQUIREMENT: Only creates 'shs_student' accounts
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

if (Auth::check()) {
    Response::redirect('dashboard.php');
}

// Process registration post
AuthController::register();

$pageTitle = 'Student Registration';
$activePage = 'register';

require __DIR__ . '/views/layouts/header.php';
?>

<section class="auth-split">
    <!-- Desktop Enrollment Context Column -->
    <aside class="auth-aside" aria-label="Student enrollment benefits">
        <div>
            <span class="badge badge-dark-accent mb-4">FREE SHS LEARNER ENROLLMENT</span>
            <h2>Start Building Real ICT Skills</h2>
            <p>
                Create your Senior High School learner account to track quiz mastery, receive automated remedial topic recommendations, and access interactive 3D hardware labs.
            </p>

            <div class="auth-feature-cards">
                <div class="auth-feature-card">
                    <div class="auth-feature-icon" aria-hidden="true">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    </div>
                    <div class="auth-feature-body">
                        <span class="auth-feature-title">8 Foundational SHS ICT Curriculum Tracks</span>
                        <span class="auth-feature-sub">Structured lessons covering IPOS, PC Hardware, Operating Systems, Networking, and Programming.</span>
                    </div>
                </div>

                <div class="auth-feature-card">
                    <div class="auth-feature-icon" aria-hidden="true">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <div class="auth-feature-body">
                        <span class="auth-feature-title">70% Proficiency Tracking &amp; Remedial Alerts</span>
                        <span class="auth-feature-sub">Personal telemetry dashboard with automated study guidance whenever a quiz score falls below 70%.</span>
                    </div>
                </div>

                <div class="auth-feature-card">
                    <div class="auth-feature-icon" aria-hidden="true">
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
                    </div>
                    <div class="auth-feature-body">
                        <span class="auth-feature-title">3D PC Assembly Lab &amp; AI Study Assistant</span>
                        <span class="auth-feature-sub">Practice hands-on motherboard and chassis assembly alongside an offline-ready ICT tutor.</span>
                    </div>
                </div>
            </div>

            <div class="auth-stats-strip" aria-label="Student learning perks">
                <div class="auth-stat-box">
                    <span class="auth-stat-val">100%</span>
                    <span class="auth-stat-lbl">Free Access</span>
                </div>
                <div class="auth-stat-box">
                    <span class="auth-stat-val">15-Step</span>
                    <span class="auth-stat-lbl">3D Build Lab</span>
                </div>
                <div class="auth-stat-box">
                    <span class="auth-stat-val">Instant</span>
                    <span class="auth-stat-lbl">Quiz Feedback</span>
                </div>
            </div>
        </div>

        <div class="auth-aside-footer">
            <span>EnriQclassroom &bull; Kurt Matthew Mangaoang &bull; Group 2</span>
            <span class="auth-aside-status">
                <span class="auth-status-dot" aria-hidden="true"></span>
                <span>Enrollment Open</span>
            </span>
        </div>
    </aside>

    <!-- Registration Card -->
    <div class="auth-card">
        <div>
            <!-- Segmented Mode Switcher Tabs -->
            <nav class="auth-mode-tabs" aria-label="Authentication mode switcher">
                <a href="<?= Response::url('login.php') ?>" class="auth-mode-tab">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    <span>Sign In</span>
                </a>
                <a href="<?= Response::url('register.php') ?>" class="auth-mode-tab active" aria-current="page">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    <span>Student Sign Up</span>
                </a>
            </nav>

            <div class="auth-header">
                <span class="badge badge-primary">SHS STUDENT ENROLLMENT</span>
                <h1>Create Student Account</h1>
                <p>Enroll to access ICT modules, formative quizzes, and personalized study recommendations</p>
            </div>

            <div class="student-perk-banner" role="note">
                <div class="student-perk-icon" aria-hidden="true">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </div>
                <div>
                    <strong style="color: var(--royal);">Senior High Learner Profile:</strong> Automatically provisions an active <code style="font-size: 0.72rem; color: var(--royal);">shs_student</code> account with full curriculum and 3D simulator access.
                </div>
            </div>

            <form action="<?= Response::url('register.php') ?>" method="POST" id="registerForm">
                <?= CSRF::field() ?>

                <div class="form-group">
                    <label class="form-label" for="full_name">Student Full Name *</label>
                    <div class="input-icon-wrap">
                        <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input class="form-control" type="text" id="full_name" name="full_name" required autofocus placeholder="e.g. Maria Clara Santos" autocomplete="name">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Student Email Address *</label>
                    <div class="input-icon-wrap">
                        <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input class="form-control" type="email" id="email" name="email" required placeholder="student@school.edu.ph" autocomplete="email">
                    </div>
                </div>

                <div class="grid-2" style="gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="grade_level">Grade Level *</label>
                        <div class="input-icon-wrap">
                            <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                            <select class="form-control" id="grade_level" name="grade_level" required>
                                <option value="Grade 11">Grade 11 (SHS)</option>
                                <option value="Grade 12">Grade 12 (SHS)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="section">Class Section *</label>
                        <div class="input-icon-wrap">
                            <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <input class="form-control" type="text" id="section" name="section" required placeholder="e.g. ICT-St. Jude">
                        </div>
                    </div>
                </div>

                <div class="grid-2" style="gap: 1rem;">
                    <div class="form-group" style="margin-bottom: 0.5rem;">
                        <label class="form-label" for="password">Password (Min. 8 chars) *</label>
                        <div class="input-icon-wrap has-trailing-btn password-input-wrap">
                            <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input class="form-control" type="password" id="password" name="password" minlength="8" required placeholder="Create password" autocomplete="new-password" oninput="validateRegPassword()">
                            <button type="button" class="password-toggle-btn" onclick="toggleRegPassword('password', 'eyeReg1')" aria-label="Toggle password visibility" title="Show/Hide Password">
                                <svg class="icon-sm" id="eyeReg1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 17px; height: 17px;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0.5rem;">
                        <label class="form-label" for="password_confirmation">Confirm Password *</label>
                        <div class="input-icon-wrap has-trailing-btn password-input-wrap">
                            <svg class="input-leading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" minlength="8" required placeholder="Confirm password" autocomplete="new-password" oninput="validateRegPassword()">
                            <button type="button" class="password-toggle-btn" onclick="toggleRegPassword('password_confirmation', 'eyeReg2')" aria-label="Toggle confirm password visibility" title="Show/Hide Password">
                                <svg class="icon-sm" id="eyeReg2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 17px; height: 17px;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Live Flexbox Password Requirements Checklist -->
                <div class="pwd-checklist mb-4" aria-live="polite">
                    <span class="pwd-check-pill" id="chk-len">○ 8+ Characters</span>
                    <span class="pwd-check-pill" id="chk-mix">○ Letters &amp; Numbers</span>
                    <span class="pwd-check-pill" id="chk-match">○ Passwords Match</span>
                </div>

                <button class="btn btn-primary btn-block mt-2" type="submit">
                    <span>Complete Student Registration</span>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>
        </div>

        <script>
        function toggleRegPassword(inputId, iconId) {
            var input = document.getElementById(inputId);
            var icon = document.getElementById(iconId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) {
                    icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
                }
            } else {
                input.type = 'password';
                if (icon) {
                    icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
                }
            }
        }

        function validateRegPassword() {
            var p1 = document.getElementById('password');
            var p2 = document.getElementById('password_confirmation');
            if (!p1 || !p2) return;

            var val1 = p1.value;
            var val2 = p2.value;

            var hasLen = val1.length >= 8;
            var hasMix = /[A-Za-z]/.test(val1) && /[0-9]/.test(val1);
            var hasMatch = val1.length >= 8 && val1 === val2;

            var elLen = document.getElementById('chk-len');
            var elMix = document.getElementById('chk-mix');
            var elMatch = document.getElementById('chk-match');

            if (elLen) {
                elLen.classList.toggle('valid', hasLen);
                elLen.textContent = (hasLen ? '✓ ' : '○ ') + '8+ Characters';
            }
            if (elMix) {
                elMix.classList.toggle('valid', hasMix);
                elMix.textContent = (hasMix ? '✓ ' : '○ ') + 'Letters & Numbers';
            }
            if (elMatch) {
                elMatch.classList.toggle('valid', hasMatch);
                elMatch.textContent = (hasMatch ? '✓ ' : '○ ') + 'Passwords Match';
            }
        }
        </script>

        <div class="auth-footer">
            Already have an account?
            <a href="<?= Response::url('login.php') ?>" style="font-weight: 700; color: var(--royal);">Sign in here</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
