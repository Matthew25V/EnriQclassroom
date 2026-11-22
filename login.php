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

require __DIR__ . '/views/layouts/header.php';
?>

<section class="auth-split">
    <!-- Desktop Brand Context Column -->
    <aside class="auth-aside" aria-label="Platform highlights">
        <div>
            <span class="badge badge-dark-accent mb-4">SHS ICT LITERACY PORTAL</span>
            <h2>Continue Your ICT Learning Journey</h2>
            <p>
                Access structured curriculum lessons, complete automated formative assessments, review personalized remedial guidance, and explore PC hardware in 3D.
            </p>
            <ul class="auth-check-list">
                <li>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Instant server-side quiz grading and pedagogical feedback</span>
                </li>
                <li>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Role-based dashboards for Students, ICT Teachers, and Admins</span>
                </li>
                <li>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Interactive 3D WebGL PC Hardware Assembly Simulation</span>
                </li>
            </ul>
        </div>
        <div class="font-mono text-xs" style="color: #94a3b8; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
            EnriQclassroom &bull; Kurt Matthew Mangaoang &bull; Group 2
        </div>
    </aside>

    <!-- Login Card -->
    <div class="auth-card">
        <div class="auth-header">
            <span class="brand-badge brand-badge-lg" style="margin-inline: auto;">EQ</span>
            <h1>Welcome Back</h1>
            <p>Sign in to your EnriQclassroom learning account</p>
        </div>

        <form action="<?= Response::url('login.php') ?>" method="POST">
            <?= CSRF::field() ?>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input class="form-control" type="email" id="email" name="email" required autofocus placeholder="name@school.edu.ph" autocomplete="email">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
            </div>

            <button class="btn btn-primary btn-block mt-2" type="submit">
                <span>Sign In</span>
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
        </form>

        <div class="auth-footer">
            Senior High School Student?
            <a href="<?= Response::url('register.php') ?>" style="font-weight: 600;">Create free account</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
