<?php
/**
 * Standalone Simulation Launch Portal & Distraction-Free 3D Workspace
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Response;

$roleNames = [
    'shs_admin'   => 'Admin',
    'ict_teacher' => 'Educator',
    'shs_student' => 'SHS Student',
];
$simRoleLabel = Auth::check() ? ($roleNames[Auth::role() ?? ''] ?? 'Learner') : 'Guest Explorer';

$pageTitle = '3D Hardware Simulation Workspace';
$activePage = 'simulation';
$layoutMode = 'theater';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Distraction-Free Workspace Header -->
<header class="sim-topbar">
    <div class="sim-topbar-left">
        <a class="brand-link" href="<?= Response::url('') ?>" aria-label="EnriQclassroom Home" style="min-height: 36px; font-size: 0.96875rem;">
            <span class="brand-badge" style="width: 1.875rem; height: 1.875rem; font-size: 0.75rem;">EQ</span>
            <span class="brand-text">Enri<span>Q</span>classroom</span>
        </a>
        <span class="badge badge-dark-accent">BuildHub 3D Lab</span>
        <span class="badge badge-gray" style="background: rgba(255,255,255,0.08); color: var(--text-light-muted); border-color: rgba(255,255,255,0.14);">
            <?= Response::e($simRoleLabel) ?>
        </span>
    </div>

    <div class="sim-topbar-right">
        <a class="btn btn-primary btn-sm" href="<?= Response::url('BuildHub.html') ?>" target="_blank" rel="noopener">
            <span>Fullscreen Tab</span>
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        </a>
        <a class="btn btn-dark btn-sm" href="<?= Response::url('hardware-simulation-hub.php') ?>">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>Exit Lab</span>
        </a>
    </div>
</header>

<!-- Maximum Viewport BuildHub.html Simulation Embed -->
<main class="sim-stage" id="main-content">
    <iframe
        class="sim-iframe"
        src="<?= Response::url('BuildHub.html') ?>"
        title="EnriQclassroom 3D PC Hardware Assembly Simulation (BuildHub)"
        allow="fullscreen"
        loading="eager">
    </iframe>
</main>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
