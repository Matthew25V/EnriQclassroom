<?php
/**
 * Hardware Simulation Hub
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/HardwareComponent.php';

use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\HardwareComponent;

$components = HardwareComponent::all();

$pageTitle = '3D PC Hardware Simulation Hub';
$activePage = 'simulation';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Header -->
<section class="page-header page-header-dark">
    <div class="container">
        <div style="max-width: 780px;">
            <span class="badge badge-dark-accent mb-2">STANDALONE 3D HARDWARE LAB &bull; BUILDHUB</span>
            <h1>3D PC Hardware Assembly Simulation</h1>
            <p class="mb-6">
                Experience personal computer hardware assembly inside an interactive, standalone WebGL 3D workspace. Learn physical component placement, socket orientations, precision tool usage, and simulated POST firmware diagnostics.
            </p>
            <div class="flex-wrap-gap">
                <a class="btn btn-primary btn-lg" href="<?= Response::url('simulation.php') ?>">
                    <span>Open Integrated 3D Workspace</span>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a class="btn btn-dark btn-lg" href="<?= Response::url('BuildHub.html') ?>" target="_blank" rel="noopener">
                    <span>Launch Fullscreen (BuildHub.html)</span>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
                <a class="btn btn-dark btn-lg" href="#components">
                    <span>Component Anatomy Guide</span>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="container section-pb">
    <!-- Guided Instructions & Objectives -->
    <div class="grid-2 mb-8">
        <div class="card card-lg flex-col-card">
            <div>
                <span class="badge badge-primary mb-2">LEARNING OBJECTIVES</span>
                <h2 class="mb-3" style="font-size: 1.25rem;">What You Will Learn in BuildHub</h2>
                <ul style="margin-left: 1.25rem; display: flex; flex-direction: column; gap: 0.5rem; color: var(--text-secondary); font-size: 0.9375rem; line-height: 1.65;">
                    <li><strong style="color: var(--text-primary);">Assembly Sequence:</strong> Follow the correct hardware order from socket latch release to thermal paste application and chassis mounting.</li>
                    <li><strong style="color: var(--text-primary);">Component Orientation:</strong> Recognize keyed connectors on DDR5 RAM, M.2 PCIe notches, and GPU retention latches.</li>
                    <li><strong style="color: var(--text-primary);">Power &amp; Thermal Distribution:</strong> Understand CPU thermal dissipation and total estimated power draw across system components.</li>
                    <li><strong style="color: var(--text-primary);">POST Verification:</strong> Run simulated Power-On Self-Test firmware to verify that every component is properly seated.</li>
                </ul>
            </div>
            <div class="card-footer-row mt-6">
                <span class="font-mono text-xs text-muted">Three.js WebGL &bull; Interactive Orbit Camera</span>
            </div>
        </div>

        <div class="card card-dark card-lg flex-col-card">
            <div>
                <span class="badge badge-dark-accent mb-2">STUDENT OPERATIONAL GUIDE</span>
                <h2 class="mb-4" style="font-size: 1.25rem; color: #ffffff;">How to Control the Simulation</h2>
                <div class="stack-sm mb-6">
                    <div class="step-item">
                        <strong style="color: #ffffff;">Camera Navigation:</strong> Left-click and drag to orbit around the motherboard workbench. Scroll or pinch to zoom.
                    </div>
                    <div class="step-item">
                        <strong style="color: #ffffff;">Precision Tools:</strong> Use tools to open the CPU retention arm, apply thermal compound, and secure screws.
                    </div>
                    <div class="step-item">
                        <strong style="color: #ffffff;">Parts Inventory:</strong> Select components in the inventory panel to install them into valid mounting slots.
                    </div>
                    <div class="step-item">
                        <strong style="color: #ffffff;">Test Boot POST:</strong> Once assembly is complete, trigger "Test Boot" to run the firmware diagnostic screen.
                    </div>
                </div>
            </div>
            <a class="btn btn-primary btn-block" href="<?= Response::url('BuildHub.html') ?>" target="_blank" rel="noopener">
                <span>Launch Standalone 3D Lab</span>
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
        </div>
    </div>

    <!-- Hardware Component Exploration Section -->
    <div id="components">
        <div class="section-header">
            <span class="badge badge-primary">REFERENCE HARDWARE</span>
            <h2 class="section-title">Hardware Component Exploration</h2>
            <p class="section-desc">Educational reference specifications for the components modeled inside the 3D lab.</p>
        </div>

        <div class="grid-4">
            <?php foreach ($components as $comp): ?>
                <article class="card card-hover flex-col-card">
                    <div>
                        <span class="badge badge-primary mb-2">
                            <?= Response::e($comp['category']) ?>
                        </span>
                        <h3 class="mb-2" style="font-size: 1rem;">
                            <?= Response::e($comp['name']) ?>
                        </h3>
                        <p class="text-secondary text-sm mb-4">
                            <?= Response::e($comp['description']) ?>
                        </p>
                    </div>

                    <?php if (!empty($comp['specs'])): ?>
                        <div class="inset-box font-mono text-xs text-secondary" style="padding: 0.75rem;">
                            <?php foreach ($comp['specs'] as $k => $v): ?>
                                <div><strong style="color: var(--text-primary);"><?= Response::e(ucfirst(str_replace('_', ' ', $k))) ?>:</strong> <?= Response::e((string)$v) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
