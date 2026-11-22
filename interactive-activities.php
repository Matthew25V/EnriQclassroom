<?php
/**
 * Interactive ICT Learning Activities
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';

use EnriKlassroom\Core\Response;

$pageTitle = 'Interactive ICT Activities';
$activePage = 'activities';

require __DIR__ . '/views/layouts/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge badge-primary">PRACTICAL EXPERIENCES</span>
        <h1>Interactive ICT Activities</h1>
        <p>Put your knowledge into practice through component matching, shortcut drills, diagnostic challenges, and hardware simulations.</p>
    </div>
</section>

<section class="container section-pb stack-lg">
    <!-- Activity 1: Component Match Challenge -->
    <div class="card card-lg">
        <div class="flex-between mb-4" style="align-items: flex-start;">
            <div>
                <span class="badge badge-primary mb-2">ACTIVITY 01 &bull; HARDWARE IDENTIFICATION</span>
                <h2 style="font-size: 1.3125rem; color: var(--text-primary);">PC Component Matching Challenge</h2>
                <p class="text-secondary text-sm mt-1">
                    Select a hardware component on the left, then select its matching functional definition on the right.
                </p>
            </div>
            <div class="inset-box text-center" style="padding: 0.625rem 1.25rem; min-width: 112px;">
                <span class="font-mono text-xs text-muted" style="display: block;">SCORE</span>
                <div id="matchScore" style="font-family: var(--font-display); font-size: 1.375rem; font-weight: 800; color: var(--primary-text);">0 / 6</div>
            </div>
        </div>

        <div id="matchFeedback" class="alert alert-info mb-6" aria-live="polite">
            <div class="alert-body">Select a hardware component on the left to begin matching.</div>
        </div>

        <div class="grid-2">
            <div>
                <h3 class="font-mono text-xs text-muted mb-3" style="text-transform: uppercase; letter-spacing: 0.05em;">
                    Hardware Components
                </h3>
                <div id="partList" class="stack-sm"></div>
            </div>

            <div>
                <h3 class="font-mono text-xs text-muted mb-3" style="text-transform: uppercase; letter-spacing: 0.05em;">
                    Component Roles &amp; Functions
                </h3>
                <div id="targetList" class="stack-sm"></div>
            </div>
        </div>
    </div>

    <!-- Activity 2: Keyboard Shortcut Blitz -->
    <div class="card card-lg">
        <div class="mb-4">
            <span class="badge badge-primary mb-2">ACTIVITY 02 &bull; DIGITAL PRODUCTIVITY</span>
            <h2 style="font-size: 1.3125rem; color: var(--text-primary);">Keyboard Shortcut Blitz Trainer</h2>
            <p class="text-secondary text-sm mt-1">
                Test your muscle memory by pressing the exact keyboard shortcut combination requested below.
            </p>
        </div>

        <div class="shortcut-stage">
            <span class="font-mono text-xs" style="color: #ff9c82; letter-spacing: 0.08em;">
                PRESS THE SHORTCUT FOR
            </span>
            <div id="shortcutPrompt" class="shortcut-prompt">
                Undo the last action
            </div>
            <div id="shortcutStatus" class="shortcut-status" aria-live="polite">
                Listening for keypress...
            </div>
            <div class="mt-6">
                <button class="btn btn-dark btn-sm" id="nextShortcut" type="button">
                    Skip / Next Shortcut &rarr;
                </button>
            </div>
        </div>
    </div>

    <!-- Activity 3: Troubleshooting Scenario Challenge -->
    <div class="card card-lg">
        <div class="mb-4">
            <span class="badge badge-primary mb-2">ACTIVITY 03 &bull; PRACTICAL TROUBLESHOOTING</span>
            <h2 style="font-size: 1.3125rem; color: var(--text-primary);">Hardware Diagnostic Scenario Challenge</h2>
            <p class="text-secondary text-sm mt-1">
                Analyze realistic computer hardware failure symptoms and apply systematic troubleshooting methodology.
            </p>
        </div>

        <div class="inset-box">
            <span class="badge badge-warning mb-3">SCENARIO: DRAM BOOT FAULT</span>
            <p class="mb-4" style="color: var(--text-primary); line-height: 1.65;">
                <strong>Symptoms:</strong> A student powers on the laboratory desktop PC. Fans spin up to maximum speed, but the monitor displays "No Signal". The motherboard debug LED labeled <strong>"DRAM"</strong> remains solid amber. What is your immediate diagnostic step?
            </p>

            <div class="stack-sm">
                <button class="btn btn-secondary btn-choice" id="diagChoiceA" type="button">
                    A) Immediately replace the Power Supply Unit with a brand-new unit.
                </button>
                <button class="btn btn-secondary btn-choice" id="diagChoiceB" type="button">
                    B) Power down, unplug the PC, and reseat the RAM sticks firmly into slots A2 and B2 until the retention latches click.
                </button>
            </div>

            <div id="diagResult" class="mt-4" style="display: none;" aria-live="polite"></div>
        </div>
    </div>

    <!-- Standalone 3D Hardware Simulation Callout -->
    <div class="card card-dark card-lg">
        <div class="grid-spotlight">
            <div>
                <span class="badge badge-dark-accent mb-2">MAJOR EDUCATIONAL SIMULATION</span>
                <h3 style="font-size: 1.5rem; color: #ffffff; margin-bottom: 0.625rem;">
                    Ready for Hands-On 3D Assembly?
                </h3>
                <p class="text-sm mb-6" style="color: var(--text-light-muted); line-height: 1.65;">
                    Launch the standalone Three.js BuildHub simulation to install processors, coolers, NVMe drives, RAM kits, and test boot firmware in a full 3D interactive viewport.
                </p>
                <div class="flex-wrap-gap">
                    <a class="btn btn-primary" href="<?= Response::url('BuildHub.html') ?>" target="_blank" rel="noopener">
                        <span>Launch BuildHub.html</span>
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                    <a class="btn btn-dark" href="<?= Response::url('hardware-simulation-hub.php') ?>">
                        Read Simulation Guide &rarr;
                    </a>
                </div>
            </div>

            <div class="card-dark-elevated">
                <div class="font-mono text-xs mb-3" style="color: #ff9c82;">SIMULATED LAB WORKFLOW</div>
                <div class="stack-sm">
                    <div class="step-item"><span>01.</span> Mount AM5 Processor &amp; Cooler</div>
                    <div class="step-item"><span>02.</span> Seat DDR5 Memory &amp; NVMe SSD</div>
                    <div class="step-item"><span>03.</span> Run Firmware POST Diagnostics</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Include Activities JS -->
<script src="<?= Response::asset('js/activities.js') ?>"></script>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
