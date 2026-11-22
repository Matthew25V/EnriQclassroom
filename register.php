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
            <span class="badge badge-dark-accent mb-4">FREE SHS LEARNER ACCOUNT</span>
            <h2>Start Building Real ICT Skills</h2>
            <p>
                Create your Senior High School learner account to record quiz progress, receive automated topic mastery recommendations, and access downloadable worksheets.
            </p>
            <ul class="auth-check-list">
                <li>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>8 foundational SHS ICT curriculum tracks &amp; study guides</span>
                </li>
                <li>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Automated 70% proficiency tracking &amp; remedial review alerts</span>
                </li>
                <li>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Offline-ready rule-based study assistant &amp; 3D PC lab</span>
                </li>
            </ul>
        </div>
        <div class="font-mono text-xs" style="color: #94a3b8; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
            EnriQclassroom &bull; Kurt Matthew Mangaoang &bull; Group 2
        </div>
    </aside>

    <!-- Registration Card -->
    <div class="auth-card">
        <div class="auth-header">
            <span class="badge badge-primary">SHS STUDENT ENROLLMENT</span>
            <h1>Create Student Account</h1>
            <p>Gain access to ICT learning modules, assessments, and recommendations</p>
        </div>

        <form action="<?= Response::url('register.php') ?>" method="POST">
            <?= CSRF::field() ?>

            <div class="form-group">
                <label class="form-label" for="full_name">Student Full Name *</label>
                <input class="form-control" type="text" id="full_name" name="full_name" required placeholder="e.g. Maria Clara Santos" autocomplete="name">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Student Email Address *</label>
                <input class="form-control" type="email" id="email" name="email" required placeholder="student@school.edu.ph" autocomplete="email">
            </div>

            <div class="grid-2" style="gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="grade_level">Grade Level *</label>
                    <select class="form-control" id="grade_level" name="grade_level" required>
                        <option value="Grade 11">Grade 11</option>
                        <option value="Grade 12">Grade 12</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="section">Class Section *</label>
                    <input class="form-control" type="text" id="section" name="section" required placeholder="e.g. ICT-11A">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password (Minimum 8 characters) *</label>
                <input class="form-control" type="password" id="password" name="password" minlength="8" required placeholder="Create a secure password" autocomplete="new-password">
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password *</label>
                <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" minlength="8" required placeholder="Re-enter your password" autocomplete="new-password">
            </div>

            <button class="btn btn-primary btn-block mt-2" type="submit">
                <span>Complete Student Registration</span>
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
        </form>

        <div class="auth-footer">
            Already have an account?
            <a href="<?= Response::url('login.php') ?>" style="font-weight: 600;">Sign in here</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
