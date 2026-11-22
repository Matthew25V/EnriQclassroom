<?php
/**
 * About EnriKlassroom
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

$pageTitle = 'About EnriQclassroom';
$activePage = 'about';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Header with Maximized Margins -->
<section class="page-header">
    <div class="container container-narrow">
        <span class="badge badge-primary">EDUCATIONAL PROPOSAL CONTEXT</span>
        <h1>About EnriQclassroom</h1>
        <p>A focused, interactive digital learning platform built specifically for Senior High School ICT education.</p>
    </div>
</section>

<section class="container container-narrow section-pb stack-lg">
    <!-- Vision & Mission Banner -->
    <div class="card card-dark card-lg">
        <span class="badge badge-dark-accent mb-3">FOUNDATIONAL GUIDING PRINCIPLES</span>
        <h2 style="font-size: 1.625rem; font-weight: 800; color: #ffffff; margin-bottom: 1.5rem;">Vision &amp; Mission</h2>

        <div class="grid-2 mb-6">
            <div class="card-dark-elevated">
                <h3 style="font-size: 1.0625rem; color: #ff9c82; margin-bottom: 0.625rem;">Our Vision</h3>
                <p class="text-sm" style="color: #cbd5e1; line-height: 1.7;">
                    To establish EnriQclassroom as an innovative and accessible digital learning destination that empowers Senior High School learners to discover, understand, and develop essential ICT competencies through interactive education, practical experiences, and intelligent automation.
                </p>
            </div>

            <div class="card-dark-elevated">
                <h3 style="font-size: 1.0625rem; color: #ff9c82; margin-bottom: 0.625rem;">Our Mission</h3>
                <p class="text-sm" style="color: #cbd5e1; line-height: 1.7;">
                    To provide beginner-friendly, accessible, and engaging ICT educational resources through a modern website that encourages independent learning, practical skill development, digital literacy, and responsible technology usage.
                </p>
            </div>
        </div>

        <div class="font-mono text-xs" style="padding-top: 1.125rem; border-top: 1px solid rgba(255,255,255,0.12); color: #ff9c82; font-weight: 600;">
            Tagline: EnriQclassroom — Learn. Explore. Practice. Innovate.
        </div>
    </div>

    <!-- Project Description -->
    <article class="card card-lg">
        <h2 class="mb-3" style="font-size: 1.375rem;">1. Project Description &amp; Background</h2>
        <p class="text-secondary mb-3" style="line-height: 1.75;">
            As secondary education adapts to modern digital requirements, Senior High School students specializing in Information and Communications Technology (ICT) require focused, accessible learning materials that bridge theoretical understanding with practical application. Traditional classroom textbooks often fail to visualize complex internal architectures, and static PDF worksheets offer no immediate feedback on student comprehension.
        </p>
        <p class="text-secondary" style="line-height: 1.75;">
            <strong style="color: var(--text-primary);">EnriQclassroom</strong> is developed to address this gap. Built as a native PHP educational website with an embedded WebGL hardware simulation lab, EnriQclassroom provides an intuitive digital learning space where learners can study core concepts, test their knowledge with automated assessments, and gain actionable learning recommendations when encountering difficulty.
        </p>
    </article>

    <!-- Statement of the Problem -->
    <article class="card card-lg">
        <h2 class="mb-3" style="font-size: 1.375rem;">2. Statement of the Problem</h2>
        <p class="text-secondary mb-4" style="line-height: 1.75;">
            Senior High School ICT learners frequently encounter the following educational challenges:
        </p>
        <ul class="lesson-list" style="margin-left: 1.25rem; display: flex; flex-direction: column; gap: 0.625rem; color: var(--text-secondary); line-height: 1.7;">
            <li><strong style="color: var(--text-primary);">Abstract Hardware Concepts:</strong> Physical PC components (e.g., CPU sockets, RAM dual-channel topologies, M.2 NVMe buses) are difficult to grasp without costly hands-on hardware labs.</li>
            <li><strong style="color: var(--text-primary);">Delayed Assessment Feedback:</strong> Manually graded quizzes mean students learn about their mistakes days or weeks later, delaying remediation.</li>
            <li><strong style="color: var(--text-primary);">Lack of Targeted Recommendations:</strong> Standard scorecards inform students that they failed, but do not provide specific, topic-level guidance on which concepts or worksheets to review.</li>
            <li><strong style="color: var(--text-primary);">Cluttered Institutional Portals:</strong> Traditional Learning Management Systems (LMS) are overloaded with administrative bureaucracy, attendance tracking, and grading registries, obscuring the primary learning experience.</li>
        </ul>
    </article>

    <!-- Objectives -->
    <article class="card card-lg">
        <h2 class="mb-4" style="font-size: 1.375rem;">3. Project Objectives</h2>
        <div class="inset-box mb-4">
            <h3 style="font-size: 1.0625rem; color: var(--primary-text); margin-bottom: 0.5rem;">General Objective</h3>
            <p class="text-secondary text-sm" style="line-height: 1.7;">
                To design and implement a responsive, automation-driven educational website that delivers organized ICT learning materials, automated assessments, rule-based recommendations, and an interactive 3D PC hardware simulation for Senior High School learners.
            </p>
        </div>

        <div>
            <h3 style="font-size: 1.0625rem; color: var(--primary-text); margin-bottom: 0.625rem;">Specific Objectives</h3>
            <ol style="margin-left: 1.25rem; display: flex; flex-direction: column; gap: 0.5rem; color: var(--text-secondary); line-height: 1.7;">
                <li>Implement a structured Learning Hub across 8 foundational ICT curriculum areas.</li>
                <li>Build an automated grading engine that evaluates multiple-choice and identification assessments server-side.</li>
                <li>Design a rule-based recommendation engine that triggers personalized review actions whenever a student scores below 70%.</li>
                <li>Integrate a standalone 3D PC hardware simulation allowing learners to explore desktop assembly steps in the browser.</li>
                <li>Provide downloadable digital learning sheets with secure upload and role-based management.</li>
                <li>Incorporate a rule-based learning assistant answering common ICT queries without third-party API dependencies.</li>
            </ol>
        </div>
    </article>

    <!-- Scope and Limitations -->
    <article class="card card-lg">
        <h2 class="mb-3" style="font-size: 1.375rem;">4. Scope and Limitations</h2>
        <p class="text-secondary mb-4" style="line-height: 1.75;">
            EnriQclassroom is strictly a <strong style="color: var(--text-primary);">supplementary educational website</strong>, NOT an institutional enterprise Learning Management System (LMS).
        </p>
        <div class="alert alert-info mb-4">
            <div class="alert-body">
                <strong>Explicit Exclusions from Scope:</strong> EnriQclassroom does not manage student enrollment registries, school tuition or accounting, institutional attendance tracking, campus scheduling, or complex faculty administration.
            </div>
        </div>
        <p class="text-secondary" style="line-height: 1.75;">
            The 3D hardware assembly simulation (<code class="font-mono text-xs">BuildHub.html</code>) operates as an independent, pre-existing educational module. In accordance with architectural directives, it remains standalone and does not require complex database telemetry or injected session tokens to function.
        </p>
    </article>

    <!-- Target Audience -->
    <article class="card card-lg">
        <h2 class="mb-4" style="font-size: 1.375rem;">5. Target Audience</h2>
        <div class="grid-3">
            <div class="inset-box">
                <strong style="display: block; color: var(--text-primary); margin-bottom: 0.375rem;">SHS Students</strong>
                <p class="text-secondary text-sm">Grade 11 &amp; 12 students taking ICT, TVL, and STEM tracks requiring computer literacy.</p>
            </div>
            <div class="inset-box">
                <strong style="display: block; color: var(--text-primary); margin-bottom: 0.375rem;">ICT Teachers</strong>
                <p class="text-secondary text-sm">Educators who publish modules, upload worksheets, author quizzes, and monitor class metrics.</p>
            </div>
            <div class="inset-box">
                <strong style="display: block; color: var(--text-primary); margin-bottom: 0.375rem;">Beginner Learners</strong>
                <p class="text-secondary text-sm">Any student or hobbyist wanting a clean, structured introduction to computing basics.</p>
            </div>
        </div>
    </article>

    <!-- Project Credits & Development Team (Strictly Preserved) -->
    <article class="card card-lg" style="border-left: 4px solid var(--primary);">
        <h2 class="mb-3" style="font-size: 1.375rem;">6. Project Credits &amp; Development Team</h2>
        <p class="text-secondary mb-4" style="line-height: 1.75;">
            EnriQclassroom was developed as a comprehensive educational research capstone to modernize Senior High School ICT learning with interactive 3D simulations and automated formative assessments.
        </p>
        <div class="grid-2">
            <div class="inset-box" style="background-color: var(--primary-light); border-color: var(--primary-border);">
                <span class="credits-kicker mb-1">Lead Full-Stack Developer &amp; Architect</span>
                <h3 style="font-size: 1.1875rem; margin-bottom: 0.375rem;">Kurt Matthew Mangaoang</h3>
                <p class="text-secondary text-sm" style="line-height: 1.65;">
                    Responsible for backend software architecture, database design, 3D WebGL computer simulation engineering, security middleware, and responsive frontend UI/UX design.
                </p>
            </div>
            <div class="inset-box" style="background-color: var(--secondary-light); border-color: #d4daf5;">
                <span class="credits-kicker mb-1" style="color: var(--secondary);">Project Collaboration &amp; Research Group</span>
                <h3 style="font-size: 1.1875rem; margin-bottom: 0.375rem;">Group 2</h3>
                <p class="text-secondary text-sm" style="line-height: 1.65;">
                    Senior High School ICT Research Group &mdash; conceptualization, curriculum alignment, digital learning sheet development, and educational usability testing.
                </p>
            </div>
        </div>
    </article>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
