<?php
/**
 * Initial Master Administrator Provisioning Wizard
 * Self-locking: automatically disables if an administrator account already exists!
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
use EnriKlassroom\Models\User;
use EnriKlassroom\Controllers\AuthController;

// If an administrator already exists, permanently lock this page
if (User::hasAnyAdmin()) {
    Response::abort(403, 'Administrator provisioning is locked. An active administrator account is already provisioned on this platform.');
}

// Process admin setup form
AuthController::setupAdmin();

$pageTitle = 'Master Administrator Setup';
require __DIR__ . '/views/layouts/header.php';
?>

<section class="container container-auth-wide auth-section">
    <div class="auth-card" style="border-top: 4px solid var(--primary);">
        <div class="auth-header">
            <span class="badge badge-warning">INITIAL PLATFORM SETUP</span>
            <h1>Provision Master Admin</h1>
            <p>Create the authorized system administrator account. This form self-locks immediately after creation.</p>
        </div>

        <form action="<?= Response::url('setup-admin.php') ?>" method="POST">
            <?= CSRF::field() ?>

            <div class="form-group">
                <label class="form-label" for="full_name">Administrator Full Name *</label>
                <input class="form-control" type="text" id="full_name" name="full_name" required placeholder="e.g. System Administrator" autocomplete="name">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Administrator Email *</label>
                <input class="form-control" type="email" id="email" name="email" required placeholder="admin@enriklassroom.local" autocomplete="email">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Master Password (Min 10 characters) *</label>
                <input class="form-control" type="password" id="password" name="password" minlength="10" required placeholder="Create a strong master password" autocomplete="new-password">
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Master Password *</label>
                <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" minlength="10" required placeholder="Re-enter master password" autocomplete="new-password">
            </div>

            <button class="btn btn-primary btn-block mt-2" type="submit">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>Provision Master Administrator</span>
            </button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
