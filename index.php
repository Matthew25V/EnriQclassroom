<?php
/**
 * EnriKlassroom Homepage — Architectural Bento & Electric Royal Glass Design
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
require_once __DIR__ . '/models/LearningCategory.php';
require_once __DIR__ . '/models/LearningModule.php';
require_once __DIR__ . '/models/Quiz.php';

use EnriKlassroom\Core\Response;
use EnriKlassroom\Core\Auth;
use EnriKlassroom\Models\LearningCategory;
use EnriKlassroom\Models\LearningModule;

$pageTitle = 'Home';
$activePage = 'home';
$categories = LearningCategory::allWithCounts();

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Architectural Bento Hero Stage -->
<section class="hero-dark">
    <div class="hero-inner">
        <div>
            <div class="hero-pill">
                <span class="hero-pill-dot" aria-hidden="true"></span>
                SENIOR HIGH SCHOOL ICT PLATFORM &bull; ENRIQCLASSROOM
            </div>
            <h1 class="hero-title">
                Learn. Explore. Practice.<br>
                <span>Innovate with Confidence.</span>
            </h1>
            <p class="hero-subtitle">
                Master essential computer concepts, understand PC hardware through interactive 3D WebGL simulations, complete automated formative assessments, and receive targeted learning recommendations.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="<?= Response::url('learning-hub.php') ?>">
                    <span>Explore Learning Hub</span>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a class="btn btn-dark btn-lg" href="<?= Response::url('hardware-simulation-hub.php') ?>">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/></svg>
                    <span>3D Hardware Lab</span>
                </a>
                <a class="btn btn-dark btn-lg" href="<?= Response::url('interactive-activities.php') ?>">
                    <span>Practical Activities</span>
                </a>
            </div>

            <!-- Live Platform Telemetry Bar -->
            <div class="hero-metrics-bar" aria-label="Platform capabilities overview">
                <div class="hero-metric-item">
                    <span class="hero-metric-val">0<?= count($categories) ?><span>+</span></span>
                    <span class="hero-metric-lbl">ICT Tracks</span>
                </div>
                <div class="hero-metric-item">
                    <span class="hero-metric-val">3D<span> Lab</span></span>
                    <span class="hero-metric-lbl">WebGL BuildHub</span>
                </div>
                <div class="hero-metric-item">
                    <span class="hero-metric-val">70<span>%</span></span>
                    <span class="hero-metric-lbl">Mastery Gate</span>
                </div>
                <div class="hero-metric-item">
                    <span class="hero-metric-val">100<span>%</span></span>
                    <span class="hero-metric-lbl">Auto-Graded</span>
                </div>
            </div>
        </div>

        <!-- Structured Bento Platform Command Panel -->
        <div class="hero-panel">
            <div class="flex-between mb-4" style="padding-bottom: 0.875rem; border-bottom: 1px solid rgba(255,255,255,0.14);">
                <span class="font-mono text-xs" style="color: #ffffff; font-weight: 700; letter-spacing: 0.08em;">SYSTEM ARCHITECTURE</span>
                <span class="badge badge-dark-accent">SHS ICT HUB</span>
            </div>
            <div class="stack-sm">
                <div class="step-item flex-between">
                    <div><span>01.</span> Structured ICT Curriculum</div>
                    <small style="color: #bfdbfe; font-weight: 700;"><?= count($categories) ?> Core Tracks</small>
                </div>
                <div class="step-item flex-between">
                    <div><span>02.</span> Automated Quiz Engine</div>
                    <small style="color: #bfdbfe; font-weight: 700;">Instant Grading</small>
                </div>
                <div class="step-item flex-between">
                    <div><span>03.</span> Smart Remediation Engine</div>
                    <small style="color: #bfdbfe; font-weight: 700;">70% Threshold</small>
                </div>
                <div class="step-item flex-between">
                    <div><span>04.</span> WebGL BuildHub 3D Lab</div>
                    <small style="color: #bfdbfe; font-weight: 700;">Interactive PC</small>
                </div>
            </div>
            <div class="mt-4" style="padding-top: 0.875rem; border-top: 1px solid rgba(255,255,255,0.12); display: flex; align-items: center; justify-content: space-between; font-size: 0.75rem; color: #bfdbfe;">
                <span class="font-mono">STATUS: ONLINE &bull; READY</span>
                <a href="<?= Response::url('register.php') ?>" style="color: #ff9c82; font-weight: 700;">Enroll Free &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Key Platform Highlights -->
<section class="section">
    <div class="container">
        <div class="section-header-center">
            <span class="badge badge-primary">AUTOMATION &amp; PRACTICE</span>
            <h2 class="section-title">Everything You Need for Foundational ICT</h2>
            <p class="section-desc">
                Designed specifically for Senior High School learners to build practical computing competencies without institutional clutter.
            </p>
        </div>

        <div class="grid-3">
            <article class="card card-hover flex-col-card">
                <div>
                    <div class="flex-between mb-3">
                        <div class="icon-box icon-box-primary" style="margin-bottom: 0;" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </div>
                        <span class="badge badge-primary">PILLAR 01</span>
                    </div>
                    <h3 class="mb-2" style="font-size: 1.1875rem;">Structured Learning Modules</h3>
                    <p class="text-secondary text-sm mb-4">
                        Clear, beginner-friendly lessons covering Computer Fundamentals, Operating Systems, Networking, and Programming logic.
                    </p>
                </div>
                <div class="card-footer-row">
                    <span class="font-mono text-xs text-muted">8 Curriculum Domains</span>
                    <a class="text-sm" style="font-weight: 700;" href="<?= Response::url('learning-hub.php') ?>">Browse Modules &rarr;</a>
                </div>
            </article>

            <article class="card card-hover flex-col-card">
                <div>
                    <div class="flex-between mb-3">
                        <div class="icon-box icon-box-success" style="margin-bottom: 0;" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </div>
                        <span class="badge badge-success">PILLAR 02</span>
                    </div>
                    <h3 class="mb-2" style="font-size: 1.1875rem;">Instant Automated Grading</h3>
                    <p class="text-secondary text-sm mb-4">
                        Complete multiple-choice and identification assessments to receive immediate scores, answer comparisons, and explanations.
                    </p>
                </div>
                <div class="card-footer-row">
                    <span class="font-mono text-xs text-muted">Real-Time Feedback</span>
                    <a class="text-sm" style="font-weight: 700;" href="<?= Response::url('learning-hub.php') ?>">Take Assessments &rarr;</a>
                </div>
            </article>

            <article class="card card-hover flex-col-card">
                <div>
                    <div class="flex-between mb-3">
                        <div class="icon-box icon-box-info" style="margin-bottom: 0;" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        </div>
                        <span class="badge badge-gray">PILLAR 03</span>
                    </div>
                    <h3 class="mb-2" style="font-size: 1.1875rem;">Personalized Recommendations</h3>
                    <p class="text-secondary text-sm mb-4">
                        Scored below 70% in a topic? The rule-based recommendation engine directs you to targeted review modules and practice sheets.
                    </p>
                </div>
                <div class="card-footer-row">
                    <span class="font-mono text-xs text-muted">Adaptive Mastery</span>
                    <a class="text-sm" style="font-weight: 700;" href="<?= Response::url('dashboard.php') ?>">View Progress &rarr;</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Hardware Simulation Spotlight Stage -->
<section class="spotlight-dark">
    <div class="container">
        <div class="grid-spotlight">
            <div>
                <span class="badge badge-dark-accent mb-3">INTERACTIVE 3D HARDWARE LAB</span>
                <h2 style="font-size: clamp(1.6rem, 3.2vw, 2.25rem); font-weight: 800; color: #ffffff; margin-bottom: 0.95rem;">
                    Explore Computer Hardware in 3D WebGL
                </h2>
                <p style="color: #dbeafe; font-size: 1.02rem; line-height: 1.72; margin-bottom: 1.85rem;">
                    Assemble an interactive desktop PC in real-time. Practice seating the CPU, securing M.2 NVMe heatshields, installing dual-channel DDR5 RAM, and mounting graphics cards inside a tempered-glass chassis.
                </p>
                <div class="flex-wrap-gap">
                    <a class="btn btn-primary" href="<?= Response::url('hardware-simulation-hub.php') ?>">
                        <span>Open Hardware Lab</span>
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                    <a class="btn btn-dark" href="<?= Response::url('simulation.php') ?>">
                        Simulation Theater
                    </a>
                </div>
            </div>

            <div class="card-dark-elevated">
                <div class="flex-between mb-4" style="padding-bottom: 0.875rem; border-bottom: 1px solid rgba(255,255,255,0.14);">
                    <div class="flex-wrap-gap" style="gap: 0.5rem;">
                        <span style="width: 9px; height: 9px; border-radius: 50%; background-color: #34d399; display: inline-block; box-shadow: 0 0 8px #34d399;" aria-hidden="true"></span>
                        <strong class="font-mono text-xs" style="color: #ffffff;">STATION 01: MOTHERBOARD WORKBENCH</strong>
                    </div>
                    <span class="font-mono text-xs" style="color: #ffb49e; font-weight: 700;">BUILDHUB v1.0</span>
                </div>

                <div class="step-grid mb-5">
                    <div class="step-item"><span>01.</span> AM5 Socket Lever</div>
                    <div class="step-item"><span>02.</span> Ryzen Processor</div>
                    <div class="step-item"><span>03.</span> Thermal Compound</div>
                    <div class="step-item"><span>04.</span> Dual-Tower Cooler</div>
                    <div class="step-item"><span>05.</span> DDR5 DIMM Kit</div>
                    <div class="step-item"><span>06.</span> M.2 NVMe Heatsink</div>
                </div>

                <a class="btn btn-primary btn-sm btn-block" href="<?= Response::url('BuildHub.html') ?>" target="_blank" rel="noopener">
                    <span>Launch BuildHub.html in Fullscreen Tab</span>
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Curriculum Learning Paths -->
<section class="section">
    <div class="container">
        <div class="section-header-row">
            <div>
                <span class="badge badge-primary">CURRICULUM TOPICS</span>
                <h2 class="section-title">Explore Key ICT Learning Categories</h2>
            </div>
            <a class="btn btn-secondary" href="<?= Response::url('learning-hub.php') ?>">
                View All Categories &rarr;
            </a>
        </div>

        <div class="grid-4">
            <?php foreach ($categories as $cat): ?>
                <article class="card card-hover flex-col-card">
                    <div>
                        <div class="flex-between mb-3">
                            <span class="badge badge-primary">
                                TRACK #<?= str_pad((string)$cat['display_order'], 2, '0', STR_PAD_LEFT) ?>
                            </span>
                            <span class="badge badge-gray"><?= (int)$cat['module_count'] ?> Lessons</span>
                        </div>
                        <h3 class="mb-2" style="font-size: 1.08rem;">
                            <?= Response::e($cat['category_name']) ?>
                        </h3>
                        <p class="text-secondary text-sm mb-4">
                            <?= Response::e($cat['description']) ?>
                        </p>
                    </div>
                    <a class="btn btn-secondary btn-sm btn-block" href="<?= Response::url('learning-hub.php?category=' . (int)$cat['category_id']) ?>">
                        Explore Topic &rarr;
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Developer & Research Credits Banner -->
<section class="section-sm">
    <div class="container">
        <div class="credits-banner">
            <div class="flex-wrap-gap">
                <span class="brand-badge brand-badge-lg">EQ</span>
                <div>
                    <h4 style="font-size: 1.125rem; font-weight: 800; color: var(--text-primary);">
                        EnriQclassroom Development Team
                    </h4>
                    <p class="text-sm text-secondary">
                        Senior High School ICT Research &amp; Interactive Learning Project
                    </p>
                </div>
            </div>
            <div class="credits-meta">
                <div>
                    <span class="credits-kicker">Main Developer</span>
                    <strong style="color: var(--text-primary); font-size: 1.02rem;">Kurt Matthew Mangaoang</strong>
                </div>
                <div>
                    <span class="credits-kicker">Project Group</span>
                    <strong style="color: var(--text-primary); font-size: 1.02rem;">Group 2</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>Ready to Accelerate Your ICT Learning?</h2>
            <p>
                Register for a free student account to track quiz attempts, receive tailored remedial recommendations, and download digital learning sheets.
            </p>
            <div class="flex-wrap-gap" style="justify-content: center;">
                <a class="btn btn-primary btn-lg" href="<?= Response::url('register.php') ?>">
                    Get Started as a Student
                </a>
                <a class="btn btn-dark btn-lg" href="<?= Response::url('about.php') ?>">
                    Read Project Details
                </a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
