<?php
/**
 * Interactive ICT Literacy Module Workspace
 * Supports the 4-stage student journey:
 *   1. Diagnostic Knowledge Check
 *   2. Interactive Learning Materials (6 consistent sections)
 *   3. Hands-On Learning Activity
 *   4. End-of-Module Assessment & Feedback
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Controllers\IctHubController;
use EnriKlassroom\Services\IctHubCurriculum;

$moduleKey = is_string($_GET['module'] ?? null) ? trim($_GET['module']) : 'word-processing';
$workspace = IctHubController::moduleView($moduleKey);

$mod = $workspace['module'];
$metrics = $workspace['metrics'];
$latestDiag = $workspace['latest_diagnostic'];
$latestAct = $workspace['latest_activity'];
$latestAssess = $workspace['latest_assessment'];
$assessHistory = $workspace['assessment_history'];

$validTabs = ['diagnostic', 'lessons', 'activity', 'assessment'];
$requestedTab = is_string($_GET['tab'] ?? null) ? trim($_GET['tab']) : '';

if (in_array($requestedTab, $validTabs, true)) {
    $activeTab = $requestedTab;
} elseif (!$metrics['diagnostic_completed']) {
    $activeTab = 'diagnostic';
} elseif ($metrics['lessons_done'] < $metrics['total_lessons']) {
    $activeTab = 'lessons';
} elseif (!$metrics['activity_completed']) {
    $activeTab = 'activity';
} else {
    $activeTab = 'assessment';
}

$lessonKeys = IctHubCurriculum::getLessonKeys();
$requestedLesson = is_string($_GET['lesson'] ?? null) ? trim($_GET['lesson']) : 'intro';
$activeLessonKey = in_array($requestedLesson, $lessonKeys, true) ? $requestedLesson : 'intro';
$activeLesson = $mod['lessons'][$activeLessonKey];
$activeLessonIdx = array_search($activeLessonKey, $lessonKeys, true);
$prevLessonKey = ($activeLessonIdx !== false && $activeLessonIdx > 0) ? $lessonKeys[$activeLessonIdx - 1] : null;
$nextLessonKey = ($activeLessonIdx !== false && isset($lessonKeys[$activeLessonIdx + 1])) ? $lessonKeys[$activeLessonIdx + 1] : null;

$retakeDiagnostic = isset($_GET['retake']) && $_GET['retake'] === '1' && $activeTab === 'diagnostic';
$retakeAssessment = isset($_GET['retake']) && $_GET['retake'] === '1' && $activeTab === 'assessment';

$pageTitle = "{$mod['title']} — ICT Literacy Hub";
$activePage = 'learning';
$layoutMode = 'dashboard';
$dashNav = 'ict-hub';

require __DIR__ . '/views/layouts/header.php';
?>

<!-- Breadcrumb & Module Context Header -->
<div class="mb-4">
    <a class="btn btn-secondary btn-sm" href="<?= Response::url('ict-literacy-hub.php') ?>">
        &larr; Back to ICT Literacy Learning Hub
    </a>
</div>

<section class="ict-workspace-head">
    <div class="flex-between" style="align-items: flex-start; gap: 1rem;">
        <div class="ict-module-brand" style="align-items: flex-start;">
            <div class="ict-module-icon-wrap" style="width: 60px; height: 60px;">
                <img src="<?= Response::asset($mod['icon']) ?>" alt="<?= Response::e($mod['reference_app']) ?> icon">
            </div>
            <div>
                <div class="flex-wrap-gap mb-2" style="gap: 0.45rem;">
                    <span class="badge badge-primary">MODULE <?= Response::e($mod['number']) ?> &bull; <?= Response::e($mod['reference_app']) ?></span>
                    <span class="badge badge-gray"><?= Response::e($mod['estimated_time']) ?></span>
                    <span class="badge <?= $metrics['is_completed'] ? 'badge-success' : ($metrics['status'] === 'in_progress' ? 'badge-warning' : 'badge-gray') ?>">
                        <?= Response::e($metrics['status_label']) ?>
                    </span>
                </div>
                <h1 style="font-size: clamp(1.4rem, 2.5vw, 1.9rem); margin: 0 0 0.35rem;">
                    <?= Response::e($mod['title']) ?>
                </h1>
                <p class="text-secondary text-sm" style="margin: 0; max-width: 72ch;">
                    <?= Response::e($mod['short_description']) ?>
                </p>
            </div>
        </div>

        <div style="min-width: 210px; flex: 0 1 260px;">
            <div class="flex-between text-xs mb-1">
                <span class="font-mono text-muted">MODULE PROGRESS</span>
                <strong class="font-mono" style="color: var(--royal);"><?= (int)$metrics['progress_pct'] ?>%</strong>
            </div>
            <div class="ict-progress-track mb-2">
                <div class="ict-progress-fill <?= $metrics['is_completed'] ? 'is-complete' : '' ?>" style="width: <?= (int)$metrics['progress_pct'] ?>%;"></div>
            </div>
            <button type="button"
                    class="btn btn-secondary btn-sm btn-block"
                    data-toggle-target="moduleObjectivesPanel"
                    aria-expanded="false">
                View Learning Objectives (<?= count($mod['objectives']) ?>)
            </button>
        </div>
    </div>

    <div class="ict-guiding-box mt-4">
        <span class="ict-guiding-label">Guiding Question</span>
        <span>&ldquo;<?= Response::e($mod['guiding_question']) ?>&rdquo;</span>
    </div>

    <div id="moduleObjectivesPanel" hidden class="mt-4 inset-box">
        <strong class="text-sm" style="color: var(--royal); display: block; margin-bottom: 0.4rem;">
            Module Learning Objectives
        </strong>
        <ol class="ict-objectives-list" style="list-style: decimal; padding-left: 1.25rem;">
            <?php foreach ($mod['objectives'] as $obj): ?>
                <li><?= Response::e($obj) ?></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- 4-Stage Learning Journey Stepper Tabs -->
<nav class="ict-stepper" aria-label="Module learning stages">
    <a class="ict-step-tab <?= $activeTab === 'diagnostic' ? 'is-active' : '' ?> <?= $metrics['diagnostic_completed'] ? 'is-done' : '' ?>"
       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=diagnostic') ?>">
        <div>
            <span class="ict-step-num">STAGE 01</span>
            <span>Diagnostic Check</span>
        </div>
        <span class="ict-step-check" aria-hidden="true"><?= $metrics['diagnostic_completed'] ? '✓' : '1' ?></span>
    </a>

    <a class="ict-step-tab <?= $activeTab === 'lessons' ? 'is-active' : '' ?> <?= $metrics['lessons_done'] >= $metrics['total_lessons'] ? 'is-done' : '' ?>"
       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=lessons&lesson=' . urlencode($activeLessonKey)) ?>">
        <div>
            <span class="ict-step-num">STAGE 02 (<?= (int)$metrics['lessons_done'] ?>/<?= (int)$metrics['total_lessons'] ?>)</span>
            <span>Learning Materials</span>
        </div>
        <span class="ict-step-check" aria-hidden="true"><?= $metrics['lessons_done'] >= $metrics['total_lessons'] ? '✓' : '2' ?></span>
    </a>

    <a class="ict-step-tab <?= $activeTab === 'activity' ? 'is-active' : '' ?> <?= $metrics['activity_completed'] ? 'is-done' : '' ?>"
       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=activity') ?>">
        <div>
            <span class="ict-step-num">STAGE 03</span>
            <span>Hands-On Activity</span>
        </div>
        <span class="ict-step-check" aria-hidden="true"><?= $metrics['activity_completed'] ? '✓' : '3' ?></span>
    </a>

    <a class="ict-step-tab <?= $activeTab === 'assessment' ? 'is-active' : '' ?> <?= $metrics['assessment_passed'] ? 'is-done' : '' ?>"
       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=assessment') ?>">
        <div>
            <span class="ict-step-num">STAGE 04</span>
            <span>Module Assessment</span>
        </div>
        <span class="ict-step-check" aria-hidden="true"><?= $metrics['assessment_passed'] ? '✓' : '4' ?></span>
    </a>
</nav>

<?php if ($activeTab === 'diagnostic'): ?>
    <!-- ================================================================ -->
    <!-- TAB 1: DIAGNOSTIC KNOWLEDGE CHECK                                -->
    <!-- ================================================================ -->
    <section aria-label="Diagnostic Knowledge Check">
        <div class="alert alert-info mb-6" role="note">
            <div class="alert-body">
                <strong>Introductory Knowledge Check (Not a High-Stakes Exam):</strong>
                Answer these quick questions based on what you already know. Your score sets a helpful starting baseline and shows what you will learn in this module.
            </div>
        </div>

        <?php if ($latestDiag && !$retakeDiagnostic): ?>
            <div class="card mb-6">
                <div class="card-header">
                    <div>
                        <span class="badge badge-primary mb-2">DIAGNOSTIC BASELINE COMPLETE</span>
                        <h2 class="card-title" style="font-size: 1.25rem;">
                            Starting Readiness: <?= Response::e($latestDiag['familiarity_level']) ?>
                        </h2>
                        <p class="text-xs text-muted" style="margin: 0.2rem 0 0;">
                            Completed on <?= date('M d, Y h:i A', strtotime($latestDiag['completed_at'])) ?>
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="font-mono" style="font-size: 1.65rem; font-weight: 800; color: var(--royal);">
                            <?= (int)$latestDiag['score'] ?> / <?= (int)$latestDiag['total_questions'] ?>
                        </div>
                        <span class="badge badge-success"><?= (float)$latestDiag['percentage'] ?>% Baseline</span>
                    </div>
                </div>

                <div class="stack-sm mb-6">
                    <?php foreach ($latestDiag['answers'] as $idx => $ans): ?>
                        <div class="inset-box" style="border-left: 3px solid <?= $ans['is_correct'] ? 'var(--success)' : 'var(--warning)' ?>;">
                            <div class="flex-between mb-1">
                                <strong class="text-sm">Q<?= $idx + 1 ?>. <?= Response::e($ans['question_text']) ?></strong>
                                <span class="badge <?= $ans['is_correct'] ? 'badge-success' : 'badge-warning' ?>">
                                    <?= $ans['is_correct'] ? 'Familiar' : 'New Concept' ?>
                                </span>
                            </div>
                            <div class="text-xs text-secondary mb-2">
                                Your response: <strong><?= Response::e($ans['submitted_answer'] ?: '(Blank)') ?></strong>
                                <?php if (!$ans['is_correct']): ?>
                                    &bull; Key concept: <strong><?= Response::e($ans['correct_answer']) ?></strong>
                                <?php endif; ?>
                            </div>
                            <div class="text-xs text-muted">
                                <?= Response::e($ans['insight']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex-between">
                    <a class="btn btn-secondary"
                       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=diagnostic&retake=1') ?>">
                        Retake Diagnostic Check
                    </a>
                    <a class="btn btn-primary"
                       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=lessons&lesson=intro') ?>">
                        Continue to Interactive Lessons &rarr;
                    </a>
                </div>
            </div>
        <?php else: ?>
            <form action="<?= Response::url('ict-hub-action.php') ?>" method="POST" id="ictDiagnosticForm">
                <?= CSRF::field() ?>
                <input type="hidden" name="action" value="submit_diagnostic">
                <input type="hidden" name="module_key" value="<?= Response::e($moduleKey) ?>">

                <?php foreach ($mod['diagnostic'] as $idx => $q): ?>
                    <fieldset class="quiz-card" style="border-style: solid;">
                        <div class="card-header">
                            <span class="font-mono text-xs" style="font-weight: 700; color: var(--royal);">
                                DIAGNOSTIC ITEM <?= $idx + 1 ?> OF <?= count($mod['diagnostic']) ?>
                            </span>
                            <span class="badge badge-gray">
                                <?= Response::e(ucwords(str_replace('_', ' ', $q['question_type']))) ?>
                            </span>
                        </div>

                        <legend class="mb-4" style="font-family: var(--font-display); font-size: 1.02rem; font-weight: 700; color: var(--text-primary); width: 100%;">
                            <?= Response::e($q['question_text']) ?>
                        </legend>

                        <?php if ($q['question_type'] === 'identification'): ?>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" for="diag_<?= Response::e($q['id']) ?>">Your answer:</label>
                                <input class="form-control"
                                       type="text"
                                       id="diag_<?= Response::e($q['id']) ?>"
                                       name="answers[<?= Response::e($q['id']) ?>]"
                                       required
                                       placeholder="<?= Response::e($q['placeholder'] ?: 'Type your answer...') ?>">
                            </div>
                        <?php else: ?>
                            <div class="stack-sm">
                                <?php foreach ($q['options'] as $opt): ?>
                                    <label class="option-label">
                                        <input type="radio"
                                               name="answers[<?= Response::e($q['id']) ?>]"
                                               value="<?= Response::e($opt) ?>"
                                               required>
                                        <span><?= Response::e($opt) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </fieldset>
                <?php endforeach; ?>

                <div class="quiz-submit-bar">
                    <a class="btn btn-secondary"
                       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=lessons&lesson=intro') ?>">
                        Skip Ahead to Lessons
                    </a>
                    <button class="btn btn-primary btn-lg" type="submit">
                        Save Diagnostic Baseline &rarr;
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </section>

<?php elseif ($activeTab === 'lessons'): ?>
    <!-- ================================================================ -->
    <!-- TAB 2: INTERACTIVE LEARNING MATERIALS (6 CONSISTENT SECTIONS)    -->
    <!-- ================================================================ -->
    <section class="ict-lesson-shell" aria-label="Interactive Lesson Sections">
        <!-- Section Index Sidebar -->
        <aside class="card card-compact">
            <h2 class="text-sm font-mono mb-3" style="font-weight: 700; color: var(--royal); text-transform: uppercase;">
                Lesson Sections (<?= (int)$metrics['lessons_done'] ?>/<?= (int)$metrics['total_lessons'] ?>)
            </h2>
            <div class="ict-lesson-nav">
                <?php foreach ($lessonKeys as $sIdx => $lKey):
                    $sec = $mod['lessons'][$lKey];
                    $isDone = in_array($lKey, $metrics['lessons_completed'], true);
                    $isActive = ($lKey === $activeLessonKey);
                ?>
                    <a class="ict-lesson-nav-link <?= $isActive ? 'is-active' : '' ?> <?= $isDone ? 'is-done' : '' ?>"
                       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=lessons&lesson=' . urlencode($lKey)) ?>">
                        <span><?= ($sIdx + 1) . '. ' . Response::e($sec['title']) ?></span>
                        <span aria-hidden="true"><?= $isDone ? '✓' : '›' ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>

        <!-- Main Lesson Canvas -->
        <article class="card">
            <div class="card-header">
                <div>
                    <span class="badge badge-primary mb-2">
                        SECTION <?= ($activeLessonIdx !== false ? $activeLessonIdx + 1 : 1) ?> OF <?= count($lessonKeys) ?>
                    </span>
                    <h2 style="font-size: 1.35rem; margin: 0;">
                        <?= Response::e($activeLesson['title']) ?>
                    </h2>
                    <p class="text-xs text-muted" style="margin: 0.25rem 0 0;">
                        <?= Response::e($activeLesson['summary']) ?>
                    </p>
                </div>
                <?php $currLessonDone = in_array($activeLessonKey, $metrics['lessons_completed'], true); ?>
                <span class="badge <?= $currLessonDone ? 'badge-success' : 'badge-gray' ?>">
                    <?= $currLessonDone ? '✓ Section Completed' : 'In Progress' ?>
                </span>
            </div>

            <div class="lesson-body">
                <?= Response::markdown($activeLesson['markdown']) ?>
            </div>

            <?php if (!empty($activeLesson['callout'])): ?>
                <div class="ict-guiding-box mt-6">
                    <span class="ict-guiding-label"><?= Response::e($activeLesson['callout']['title']) ?></span>
                    <span><?= Response::e($activeLesson['callout']['body']) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($activeLesson['table_preview'])): ?>
                <div class="overflow-x-auto mt-6">
                    <table class="table">
                        <thead>
                            <tr>
                                <?php foreach ($activeLesson['table_preview']['headers'] as $th): ?>
                                    <th><?= Response::e($th) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activeLesson['table_preview']['rows'] as $row): ?>
                                <tr>
                                    <?php foreach ($row as $cell): ?>
                                        <td><?= Response::e($cell) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php if (!empty($activeLesson['quick_checks'])): ?>
                <div class="stack-md mt-6">
                    <?php foreach ($activeLesson['quick_checks'] as $kcIdx => $kc): ?>
                        <div class="inset-box ict-kc-card"
                             data-correct-index="<?= (int)$kc['correct_index'] ?>"
                             data-feedback="<?= Response::e($kc['feedback']) ?>">
                            <div class="text-xs font-mono mb-2" style="font-weight: 700; color: var(--royal);">
                                REINFORCEMENT CHECK <?= $kcIdx + 1 ?>
                            </div>
                            <p class="mb-3" style="font-weight: 700; color: var(--text-primary); font-size: 0.95rem;">
                                <?= Response::e($kc['question']) ?>
                            </p>
                            <div class="stack-sm mb-3">
                                <?php foreach ($kc['options'] as $optIdx => $opt): ?>
                                    <label class="option-label">
                                        <input type="radio" name="kc_<?= Response::e($kc['id']) ?>" value="<?= (int)$optIdx ?>">
                                        <span class="text-sm"><?= Response::e($opt) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm ict-kc-check-btn">
                                Check Answer
                            </button>
                            <div class="ict-kc-feedback" hidden></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Bottom Section Completion & Navigation Bar -->
            <div class="quiz-submit-bar mt-8" style="border-top: 1px solid var(--surface-border); padding-top: 1.25rem;">
                <div>
                    <?php if ($prevLessonKey): ?>
                        <a class="btn btn-secondary"
                           href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=lessons&lesson=' . urlencode($prevLessonKey)) ?>">
                            &larr; Previous Section
                        </a>
                    <?php endif; ?>
                </div>

                <form action="<?= Response::url('ict-hub-action.php') ?>" method="POST" class="inline-form">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="action" value="complete_lesson">
                    <input type="hidden" name="module_key" value="<?= Response::e($moduleKey) ?>">
                    <input type="hidden" name="lesson_key" value="<?= Response::e($activeLessonKey) ?>">
                    <button class="btn btn-primary" type="submit">
                        <?php if ($nextLessonKey): ?>
                            <span><?= $currLessonDone ? 'Next Section' : 'Mark Section Complete &amp; Continue' ?> &rarr;</span>
                        <?php else: ?>
                            <span><?= $currLessonDone ? 'Proceed to Hands-On Activity' : 'Complete Lessons &amp; Start Activity' ?> &rarr;</span>
                        <?php endif; ?>
                    </button>
                </form>
            </div>
        </article>
    </section>

<?php elseif ($activeTab === 'activity'): ?>
    <!-- ================================================================ -->
    <!-- TAB 3: HANDS-ON LEARNING ACTIVITIES                              -->
    <!-- ================================================================ -->
    <?php
        $savedAct = $latestAct['submission'] ?? ($metrics['activity_state'] ?? []);
        $taskResults = $savedAct['task_results'] ?? [];
    ?>
    <section aria-label="Hands-on Learning Activity">
        <div class="card mb-6">
            <div class="card-header">
                <div>
                    <span class="badge badge-primary mb-2">PRACTICAL LAB</span>
                    <h2 class="card-title" style="font-size: 1.3rem;">
                        <?= Response::e($mod['activity']['title']) ?>
                    </h2>
                    <p class="text-sm text-secondary" style="margin: 0.25rem 0 0;">
                        <?= Response::e($mod['activity']['description']) ?>
                    </p>
                </div>
                <span class="badge <?= $metrics['activity_completed'] ? 'badge-success' : 'badge-warning' ?>">
                    <?= $metrics['activity_completed'] ? '✓ Activity Completed (100%)' : 'Pending Verification' ?>
                </span>
            </div>

            <?php if (!empty($taskResults)): ?>
                <div class="stack-sm mb-2">
                    <?php foreach ($taskResults as $tr): ?>
                        <div class="alert <?= $tr['passed'] ? 'alert-success' : 'alert-warning' ?>" style="margin-bottom: 0;">
                            <div class="alert-body text-sm">
                                <strong><?= Response::e($tr['title']) ?>:</strong>
                                <?= Response::e($tr['feedback']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <form action="<?= Response::url('ict-hub-action.php') ?>" method="POST" id="ictActivityForm">
            <?= CSRF::field() ?>
            <input type="hidden" name="action" value="submit_activity">
            <input type="hidden" name="module_key" value="<?= Response::e($moduleKey) ?>">

            <?php if ($moduleKey === 'word-processing'):
                $savedBold = !empty($savedAct['fmt_bold']);
                $savedCenter = !empty($savedAct['fmt_center']);
                $savedHeading = !empty($savedAct['fmt_heading']);
                $savedBullets = !empty($savedAct['fmt_bullets']);
                $savedMatches = is_array($savedAct['matches'] ?? null) ? $savedAct['matches'] : [];
                $savedSeq = is_array($savedAct['seq'] ?? null) ? $savedAct['seq'] : [];
            ?>
                <!-- WORD PROCESSING TASK 1 -->
                <div class="card mb-6" id="wpWorkbench">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Task 1: Document Formatting Workbench</h3>
                            <p class="text-xs text-muted" style="margin: 0.2rem 0 0;">
                                Toggle all four Ribbon tools below to style the unformatted document draft.
                            </p>
                        </div>
                        <span class="badge badge-gray" id="wpWorkbenchStatus">0 / 4 Formatting Rules Applied</span>
                    </div>

                    <input type="hidden" name="fmt_bold" id="input_fmt_bold" value="<?= $savedBold ? '1' : '' ?>">
                    <input type="hidden" name="fmt_center" id="input_fmt_center" value="<?= $savedCenter ? '1' : '' ?>">
                    <input type="hidden" name="fmt_heading" id="input_fmt_heading" value="<?= $savedHeading ? '1' : '' ?>">
                    <input type="hidden" name="fmt_bullets" id="input_fmt_bullets" value="<?= $savedBullets ? '1' : '' ?>">

                    <div class="wp-ribbon" role="toolbar" aria-label="Simulated Word formatting ribbon">
                        <button type="button" class="wp-tool-btn" data-wp-format="fmt_bold" aria-pressed="<?= $savedBold ? 'true' : 'false' ?>">
                            <strong>B</strong> Bold Title
                        </button>
                        <button type="button" class="wp-tool-btn" data-wp-format="fmt_center" aria-pressed="<?= $savedCenter ? 'true' : 'false' ?>">
                            ≡ Center Align Title
                        </button>
                        <button type="button" class="wp-tool-btn" data-wp-format="fmt_heading" aria-pressed="<?= $savedHeading ? 'true' : 'false' ?>">
                            H1 Section Heading
                        </button>
                        <button type="button" class="wp-tool-btn" data-wp-format="fmt_bullets" aria-pressed="<?= $savedBullets ? 'true' : 'false' ?>">
                            • Bullet List
                        </button>
                    </div>

                    <div class="wp-doc-canvas" aria-label="Live Word document preview">
                        <div class="wp-doc-title" id="wpPreviewTitle">SHS ICT Productivity Study Guide</div>
                        <p class="text-sm text-secondary">
                            Word processors organize ideas clearly before documents are exported as PDFs or printed for class evaluation.
                        </p>
                        <div class="wp-doc-heading" id="wpPreviewHeading">Key Features Applied Today</div>
                        <ul class="wp-doc-list" id="wpPreviewList">
                            <li>Consistent headings help readers scan long research sections</li>
                            <li>Structured tables compare numeric data cleanly</li>
                            <li>Proper alignment balances whitespace across pages</li>
                        </ul>
                    </div>
                </div>

                <!-- WORD PROCESSING TASK 2 -->
                <div class="card mb-6">
                    <h3 class="card-title mb-2">Task 2: Essential Tool Matching</h3>
                    <p class="text-sm text-secondary mb-4">Select the best Word feature for each practical situation.</p>
                    <div class="stack-md">
                        <?php foreach ($mod['activity']['tool_matches'] as $item): ?>
                            <div class="inset-box">
                                <label class="form-label" for="wp_match_<?= Response::e($item['id']) ?>">
                                    <?= Response::e($item['prompt']) ?>
                                </label>
                                <select class="form-control"
                                        id="wp_match_<?= Response::e($item['id']) ?>"
                                        name="matches[<?= Response::e($item['id']) ?>]"
                                        required>
                                    <option value="">-- Choose a Word feature --</option>
                                    <?php foreach ($item['options'] as $opt): ?>
                                        <option value="<?= Response::e($opt) ?>" <?= ($savedMatches[$item['id']] ?? '') === $opt ? 'selected' : '' ?>>
                                            <?= Response::e($opt) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- WORD PROCESSING TASK 3 -->
                <?php
                    $seqChoices = [
                        'Data Comparison Table & Diagram',
                        'Conclusion & Page Footer',
                        'Document Title & Header',
                        'Introductory Paragraph',
                    ];
                ?>
                <div class="card mb-6">
                    <h3 class="card-title mb-2">Task 3: Logical Document Content Order</h3>
                    <p class="text-sm text-secondary mb-4">Assign the correct top-to-bottom order for a formal SHS report.</p>
                    <div class="grid-2" style="gap: 1rem;">
                        <?php for ($pos = 0; $pos < 4; $pos++): ?>
                            <div>
                                <label class="form-label" for="wp_seq_<?= $pos ?>">Position <?= $pos + 1 ?></label>
                                <select class="form-control" id="wp_seq_<?= $pos ?>" name="seq[<?= $pos ?>]" required>
                                    <option value="">-- Select section --</option>
                                    <?php foreach ($seqChoices as $choice): ?>
                                        <option value="<?= Response::e($choice) ?>" <?= ($savedSeq[$pos] ?? '') === $choice ? 'selected' : '' ?>>
                                            <?= Response::e($choice) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

            <?php elseif ($moduleKey === 'database-applications'):
                $savedAnatomy = is_array($savedAct['anatomy'] ?? null) ? $savedAct['anatomy'] : [];
                $savedQGrade = (string)($savedAct['query_grade'] ?? '');
                $savedQStrand = (string)($savedAct['query_strand'] ?? '');
                $savedQCount = (string)($savedAct['query_count'] ?? '');
                $savedMatches = is_array($savedAct['matches'] ?? null) ? $savedAct['matches'] : [];
            ?>
                <!-- DATABASE TASK 1 & TASK 2 (TABLE INSPECTOR + LIVE QUERY) -->
                <div class="card mb-6" id="dbQueryBuilder">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Tasks 1 &amp; 2: SHS_Students Table Inspector &amp; Query Builder</h3>
                            <p class="text-xs text-muted" style="margin: 0.2rem 0 0;">
                                Examine the sample table, run a Query for <strong>Grade 11</strong> &amp; <strong>ICT</strong>, and answer the questions below.
                            </p>
                        </div>
                        <span class="badge badge-primary" id="dbQueryResultCount">Query Output: 5 matching records found</span>
                    </div>

                    <!-- Interactive Query Toolbar -->
                    <div class="inset-box mb-4">
                        <div class="grid-3" style="gap: 0.75rem; align-items: end;">
                            <div>
                                <label class="form-label" for="dbQueryGrade">Filter Grade_Level</label>
                                <select class="form-control" id="dbQueryGrade" name="query_grade" required>
                                    <option value="">-- All Grades --</option>
                                    <option value="Grade 11" <?= $savedQGrade === 'Grade 11' ? 'selected' : '' ?>>Grade 11</option>
                                    <option value="Grade 12" <?= $savedQGrade === 'Grade 12' ? 'selected' : '' ?>>Grade 12</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="dbQueryStrand">Filter Strand</label>
                                <select class="form-control" id="dbQueryStrand" name="query_strand" required>
                                    <option value="">-- All Strands --</option>
                                    <option value="ICT" <?= $savedQStrand === 'ICT' ? 'selected' : '' ?>>ICT</option>
                                    <option value="STEM" <?= $savedQStrand === 'STEM' ? 'selected' : '' ?>>STEM</option>
                                    <option value="ABM" <?= $savedQStrand === 'ABM' ? 'selected' : '' ?>>ABM</option>
                                </select>
                            </div>
                            <div class="flex-wrap-gap">
                                <button type="button" class="btn btn-primary btn-sm" id="dbRunQueryBtn">Run Query Filter</button>
                                <button type="button" class="btn btn-secondary btn-sm" id="dbResetQueryBtn">Show All</button>
                            </div>
                        </div>
                        <div class="font-mono text-xs mt-3" id="dbQuerySqlReadout" style="color: var(--royal);">
                            SELECT Student_ID, Full_Name, Grade_Level, Strand FROM SHS_Students;
                        </div>
                    </div>

                    <!-- Live Database Table -->
                    <div class="overflow-x-auto mb-6">
                        <table class="table">
                            <thead>
                                <tr>
                                    <?php foreach ($mod['activity']['sample_table']['columns'] as $col): ?>
                                        <th><?= Response::e($col) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mod['activity']['sample_table']['rows'] as $r): ?>
                                    <tr class="db-table-row" data-grade="<?= Response::e($r[2]) ?>" data-strand="<?= Response::e($r[3]) ?>">
                                        <?php foreach ($r as $cIdx => $val): ?>
                                            <td><?= $cIdx === 0 ? '<code>' . Response::e($val) . '</code>' : Response::e($val) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Task 1 Verification -->
                    <h4 class="text-sm font-mono mb-3" style="font-weight: 700; color: var(--royal);">TASK 1 CHECKS: TABLE ANATOMY</h4>
                    <div class="grid-3 mb-6" style="gap: 0.75rem;">
                        <div>
                            <label class="form-label" for="db_pk">Which column serves as the Primary Key?</label>
                            <select class="form-control" id="db_pk" name="anatomy[primary_key_field]" required>
                                <option value="">-- Select column --</option>
                                <?php foreach ($mod['activity']['sample_table']['columns'] as $col): ?>
                                    <option value="<?= Response::e($col) ?>" <?= ($savedAnatomy['primary_key_field'] ?? '') === $col ? 'selected' : '' ?>>
                                        <?= Response::e($col) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label" for="db_field">What is a "Field" in this table?</label>
                            <select class="form-control" id="db_field" name="anatomy[field_def]" required>
                                <option value="">-- Select definition --</option>
                                <option value="vertical_column" <?= ($savedAnatomy['field_def'] ?? '') === 'vertical_column' ? 'selected' : '' ?>>A vertical column storing one attribute (e.g., Strand)</option>
                                <option value="horizontal_row" <?= ($savedAnatomy['field_def'] ?? '') === 'horizontal_row' ? 'selected' : '' ?>>A horizontal row holding all values of one student</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label" for="db_rec">What is a "Record" in this table?</label>
                            <select class="form-control" id="db_rec" name="anatomy[record_def]" required>
                                <option value="">-- Select definition --</option>
                                <option value="horizontal_row" <?= ($savedAnatomy['record_def'] ?? '') === 'horizontal_row' ? 'selected' : '' ?>>A horizontal row representing one complete student entry</option>
                                <option value="vertical_column" <?= ($savedAnatomy['record_def'] ?? '') === 'vertical_column' ? 'selected' : '' ?>>A single column header name</option>
                            </select>
                        </div>
                    </div>

                    <!-- Task 2 Verification -->
                    <h4 class="text-sm font-mono mb-2" style="font-weight: 700; color: var(--royal);">TASK 2 CHECK: QUERY RESULT COUNT</h4>
                    <div class="form-group" style="max-width: 360px; margin-bottom: 0;">
                        <label class="form-label" for="db_qcount">
                            After running <code>Grade_Level = 'Grade 11'</code> AND <code>Strand = 'ICT'</code>, how many student records match?
                        </label>
                        <input class="form-control" type="number" min="0" max="10" id="db_qcount" name="query_count" value="<?= Response::e($savedQCount) ?>" required placeholder="Enter count...">
                    </div>
                </div>

                <!-- DATABASE TASK 3 -->
                <div class="card mb-6">
                    <h3 class="card-title mb-2">Task 3: Microsoft Access Object Roles</h3>
                    <p class="text-sm text-secondary mb-4">Match each school or office task to the proper Access object (Form, Query, or Report).</p>
                    <div class="stack-md">
                        <?php foreach ($mod['activity']['object_matches'] as $item): ?>
                            <div class="inset-box">
                                <label class="form-label" for="db_match_<?= Response::e($item['id']) ?>">
                                    <?= Response::e($item['prompt']) ?>
                                </label>
                                <select class="form-control" id="db_match_<?= Response::e($item['id']) ?>" name="matches[<?= Response::e($item['id']) ?>]" required>
                                    <option value="">-- Select Access Object --</option>
                                    <?php foreach ($item['options'] as $opt): ?>
                                        <option value="<?= Response::e($opt) ?>" <?= ($savedMatches[$item['id']] ?? '') === $opt ? 'selected' : '' ?>>
                                            <?= Response::e($opt) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php else:
                // WEB DESIGNING LAB
                $savedMatches = is_array($savedAct['matches'] ?? null) ? $savedAct['matches'] : [];
                $savedHtml = array_key_exists('layer_html', $savedAct) ? !empty($savedAct['layer_html']) : true;
                $savedCss = !empty($savedAct['layer_css']);
                $savedJs = !empty($savedAct['layer_js']);
                $savedViewport = !empty($savedAct['viewport_tested']);
                $savedUxAns = (string)($savedAct['ux_answer'] ?? '');
            ?>
                <!-- WEB DESIGNING TASK 1 -->
                <div class="card mb-6">
                    <h3 class="card-title mb-2">Task 1: Web Development Tools &amp; Languages Matcher</h3>
                    <p class="text-sm text-secondary mb-4">Pair each description with HTML, CSS, JavaScript, or Visual Studio Code.</p>
                    <div class="stack-md">
                        <?php foreach ($mod['activity']['tool_matches'] as $item): ?>
                            <div class="inset-box">
                                <label class="form-label" for="web_match_<?= Response::e($item['id']) ?>">
                                    <?= Response::e($item['prompt']) ?>
                                </label>
                                <select class="form-control" id="web_match_<?= Response::e($item['id']) ?>" name="matches[<?= Response::e($item['id']) ?>]" required>
                                    <option value="">-- Select Tool / Language --</option>
                                    <?php foreach ($item['options'] as $opt): ?>
                                        <option value="<?= Response::e($opt) ?>" <?= ($savedMatches[$item['id']] ?? '') === $opt ? 'selected' : '' ?>>
                                            <?= Response::e($opt) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- WEB DESIGNING TASK 2 -->
                <div class="card mb-6" id="webStudioLab">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Task 2: Interactive VS Code Structure, Style &amp; Script Explorer</h3>
                            <p class="text-xs text-muted" style="margin: 0.2rem 0 0;">
                                Enable all three web layers below and toggle <strong>Mobile (375px)</strong> preview to test responsive design!
                            </p>
                        </div>
                        <div class="flex-wrap-gap">
                            <button type="button" class="btn btn-secondary btn-sm is-active" data-viewport-mode="desktop">Desktop</button>
                            <button type="button" class="btn btn-secondary btn-sm" data-viewport-mode="mobile">Mobile (375px)</button>
                            <span class="badge <?= $savedViewport ? 'badge-success' : 'badge-gray' ?>" id="webViewportBadge">
                                <?= $savedViewport ? '✓ Mobile Tested' : 'Test Mobile View' ?>
                            </span>
                        </div>
                    </div>

                    <input type="hidden" name="viewport_tested" id="input_viewport_tested" value="<?= $savedViewport ? '1' : '' ?>">

                    <div class="flex-wrap-gap mb-4">
                        <label class="option-label" style="flex: 1 1 180px;">
                            <input type="checkbox" id="toggleLayerHtml" name="layer_html" value="1" <?= $savedHtml ? 'checked' : '' ?>>
                            <span><strong>HTML</strong> Structure</span>
                        </label>
                        <label class="option-label" style="flex: 1 1 180px;">
                            <input type="checkbox" id="toggleLayerCss" name="layer_css" value="1" <?= $savedCss ? 'checked' : '' ?>>
                            <span><strong>CSS</strong> Visual Styling</span>
                        </label>
                        <label class="option-label" style="flex: 1 1 180px;">
                            <input type="checkbox" id="toggleLayerJs" name="layer_js" value="1" <?= $savedJs ? 'checked' : '' ?>>
                            <span><strong>JavaScript</strong> Interactivity</span>
                        </label>
                    </div>

                    <div class="vscode-shell">
                        <!-- Mini VS Code Viewer -->
                        <div class="vscode-editor">
                            <div class="vscode-tabs" role="tablist">
                                <button type="button" class="vscode-tab-btn is-active" data-vscode-tab="html">index.html</button>
                                <button type="button" class="vscode-tab-btn" data-vscode-tab="css">styles.css</button>
                                <button type="button" class="vscode-tab-btn" data-vscode-tab="js">app.js</button>
                            </div>
                            <pre class="vscode-code-pane" data-vscode-pane="html">&lt;section class="club-card"&gt;
  &lt;h2&gt;SHS ICT Coding Club&lt;/h2&gt;
  &lt;p&gt;Weekly web design &amp; 3D lab.&lt;/p&gt;
  &lt;button id="joinBtn"&gt;Join ICT Club&lt;/button&gt;
&lt;/section&gt;</pre>
                            <pre class="vscode-code-pane" data-vscode-pane="css" style="display: none;">.club-card {
  background: #eef2ff;
  border: 1px solid #c7d2fe;
  border-radius: 12px;
  padding: 16px;
}
#joinBtn {
  background: #f56642;
  color: #ffffff;
}</pre>
                            <pre class="vscode-code-pane" data-vscode-pane="js" style="display: none;">document.getElementById('joinBtn')
  .addEventListener('click', () => {
    showNotice('Registration preview opened!');
  });</pre>
                        </div>

                        <!-- Live Browser Preview Panel -->
                        <div class="web-preview-frame" id="webLivePreviewFrame">
                            <div class="text-xs font-mono text-muted mb-2">BROWSER PREVIEW</div>
                            <div id="webPreviewEmpty" style="display: none;" class="text-sm text-muted">
                                HTML layer disabled — no webpage structure is rendered.
                            </div>
                            <div id="webPreviewContent" class="preview-card-demo">
                                <div class="preview-heading-demo">SHS ICT Coding Club</div>
                                <p class="text-sm" style="margin: 0;">Weekly hands-on web design and hardware labs every Friday.</p>
                                <button type="button" id="webPreviewCta" class="preview-btn-demo">Join ICT Club</button>
                                <div class="text-xs mt-2" id="webPreviewJsStatus"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- WEB DESIGNING TASK 3 -->
                <div class="card mb-6">
                    <h3 class="card-title mb-2">Task 3: Responsive Design &amp; User Experience (UX) Check</h3>
                    <p class="text-sm text-secondary mb-3"><?= Response::e($mod['activity']['ux_question']['prompt']) ?></p>
                    <div class="stack-sm">
                        <?php foreach ($mod['activity']['ux_question']['options'] as $opt): ?>
                            <label class="option-label">
                                <input type="radio" name="ux_answer" value="<?= Response::e($opt) ?>" <?= $savedUxAns === $opt ? 'checked' : '' ?> required>
                                <span class="text-sm"><?= Response::e($opt) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="quiz-submit-bar">
                <a class="btn btn-secondary"
                   href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=lessons&lesson=knowledge-check') ?>">
                    &larr; Review Lesson Materials
                </a>
                <button class="btn btn-primary btn-lg" type="submit">
                    Verify &amp; Save Activity &rarr;
                </button>
            </div>
        </form>
    </section>

<?php else: ?>
    <!-- ================================================================ -->
    <!-- TAB 4: END-OF-MODULE ASSESSMENT & EVALUATION                     -->
    <!-- ================================================================ -->
    <section aria-label="Module Assessment">
        <?php if ($latestAssess && !$retakeAssessment):
            $passed = $latestAssess['status'] === 'passed';
        ?>
            <!-- Assessment Result & Feedback Breakdown -->
            <div class="card mb-6" style="border-left: 4px solid <?= $passed ? 'var(--success)' : 'var(--warning)' ?>;">
                <div class="flex-between" style="align-items: flex-start;">
                    <div>
                        <span class="badge <?= $passed ? 'badge-success' : 'badge-warning' ?> mb-2">
                            <?= $passed ? 'ASSESSMENT PASSED' : 'NEEDS FURTHER REVIEW' ?>
                        </span>
                        <h2 style="font-size: 1.35rem; margin: 0 0 0.25rem;">
                            <?= Response::e($mod['title']) ?> — Final Assessment Result
                        </h2>
                        <p class="text-xs text-muted" style="margin: 0;">
                            Submitted on <?= date('M d, Y h:i A', strtotime($latestAssess['completed_at'])) ?> &bull; Passing Benchmark: <?= (int)$latestAssess['passing_score'] ?>%
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="font-mono" style="font-size: 2rem; font-weight: 800; color: <?= $passed ? 'var(--success)' : 'var(--warning)' ?>;">
                            <?= (float)$latestAssess['percentage'] ?>%
                        </div>
                        <div class="text-xs font-mono text-muted">
                            <?= (int)$latestAssess['score'] ?> / <?= (int)$latestAssess['total_questions'] ?> Correct
                        </div>
                    </div>
                </div>

                <div class="flex-wrap-gap mt-4">
                    <a class="btn btn-secondary btn-sm"
                       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=lessons&lesson=intro') ?>">
                        Review Lesson Materials
                    </a>
                    <a class="btn btn-primary btn-sm"
                       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=assessment&retake=1') ?>">
                        Retake Assessment
                    </a>
                    <a class="btn btn-secondary btn-sm" href="<?= Response::url('ict-literacy-hub.php') ?>">
                        Return to Hub Overview
                    </a>
                </div>
            </div>

            <div class="stack-md mb-6">
                <?php foreach ($latestAssess['answers'] as $idx => $ans): ?>
                    <article class="card" style="border-left: 4px solid <?= $ans['is_correct'] ? 'var(--success)' : 'var(--error)' ?>;">
                        <div class="flex-between mb-2">
                            <span class="font-mono text-xs text-muted">QUESTION <?= $idx + 1 ?></span>
                            <span class="badge <?= $ans['is_correct'] ? 'badge-success' : 'badge-danger' ?>">
                                <?= $ans['is_correct'] ? 'Correct (+1)' : 'Incorrect (0)' ?>
                            </span>
                        </div>
                        <h3 class="mb-3" style="font-size: 1rem;">
                            <?= Response::e($ans['question_text']) ?>
                        </h3>
                        <div class="grid-2 mb-3" style="gap: 0.75rem;">
                            <div class="answer-box <?= $ans['is_correct'] ? 'answer-box-correct' : 'answer-box-wrong' ?>">
                                <span class="font-mono text-xs" style="display: block; opacity: 0.85;">YOUR ANSWER</span>
                                <strong><?= Response::e($ans['submitted_answer'] ?: '(No Answer)') ?></strong>
                            </div>
                            <div class="answer-box answer-box-correct">
                                <span class="font-mono text-xs" style="display: block; opacity: 0.85;">CORRECT ANSWER</span>
                                <strong><?= Response::e($ans['correct_answer']) ?></strong>
                            </div>
                        </div>
                        <div class="inset-box text-sm text-secondary">
                            <strong class="font-mono text-xs" style="color: var(--royal); display: block; margin-bottom: 0.2rem;">
                                FEEDBACK &amp; EXPLANATION
                            </strong>
                            <?= Response::e($ans['explanation']) ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($assessHistory)): ?>
                <div class="card">
                    <h3 class="card-title mb-3">Your Assessment Attempt History</h3>
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Score</th>
                                    <th>Percentage</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assessHistory as $h): ?>
                                    <tr>
                                        <td><?= date('M d, Y h:i A', strtotime($h['completed_at'])) ?></td>
                                        <td><?= (int)$h['score'] ?> / <?= (int)$h['total_questions'] ?></td>
                                        <td><strong><?= (float)$h['percentage'] ?>%</strong></td>
                                        <td>
                                            <span class="badge <?= $h['status'] === 'passed' ? 'badge-success' : 'badge-warning' ?>">
                                                <?= $h['status'] === 'passed' ? 'Passed' : 'Needs Review' ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- Active Module Assessment Form (Zero Correct Answers Exposed Prior to Submission) -->
            <div class="alert alert-info mb-6">
                <div class="alert-body">
                    <strong>Module Assessment Instructions:</strong>
                    Answer all <?= count($mod['assessment']) ?> questions aligned with this module's learning objectives. You need at least <strong><?= IctHubCurriculum::PASSING_SCORE ?>%</strong> to pass. Correct answers and explanations will appear after you submit.
                </div>
            </div>

            <div class="card card-compact mb-6">
                <div class="flex-between text-xs font-mono mb-2">
                    <span class="text-muted">ASSESSMENT COMPLETION</span>
                    <strong id="ictAssessProgressLabel" style="color: var(--royal);">0 / <?= count($mod['assessment']) ?> Answered</strong>
                </div>
                <div class="ict-progress-track">
                    <div class="ict-progress-fill" id="ictAssessProgressFill" style="width: 0%;"></div>
                </div>
            </div>

            <form action="<?= Response::url('ict-hub-action.php') ?>"
                  method="POST"
                  id="ictAssessmentForm"
                  data-total-questions="<?= count($mod['assessment']) ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="action" value="submit_assessment">
                <input type="hidden" name="module_key" value="<?= Response::e($moduleKey) ?>">

                <?php foreach ($mod['assessment'] as $idx => $q): ?>
                    <fieldset class="quiz-card" style="border-style: solid;">
                        <div class="card-header">
                            <span class="font-mono text-xs" style="font-weight: 700; color: var(--royal);">
                                QUESTION <?= $idx + 1 ?> OF <?= count($mod['assessment']) ?>
                            </span>
                            <span class="badge badge-gray">
                                <?= Response::e(ucwords(str_replace('_', ' ', $q['question_type']))) ?>
                            </span>
                        </div>

                        <legend class="mb-4" style="font-family: var(--font-display); font-size: 1.04rem; font-weight: 700; color: var(--text-primary); width: 100%;">
                            <?= Response::e($q['question_text']) ?>
                        </legend>

                        <?php if ($q['question_type'] === 'identification'): ?>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" for="assess_<?= Response::e($q['id']) ?>">Type your answer:</label>
                                <input class="form-control"
                                       type="text"
                                       id="assess_<?= Response::e($q['id']) ?>"
                                       name="answers[<?= Response::e($q['id']) ?>]"
                                       required
                                       placeholder="<?= Response::e($q['placeholder'] ?: 'Enter answer...') ?>">
                            </div>
                        <?php else: ?>
                            <div class="stack-sm">
                                <?php foreach ($q['options'] as $opt): ?>
                                    <label class="option-label">
                                        <input type="radio"
                                               name="answers[<?= Response::e($q['id']) ?>]"
                                               value="<?= Response::e($opt) ?>"
                                               required>
                                        <span><?= Response::e($opt) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </fieldset>
                <?php endforeach; ?>

                <div class="quiz-submit-bar">
                    <a class="btn btn-secondary"
                       href="<?= Response::url('ict-module.php?module=' . urlencode($moduleKey) . '&tab=lessons&lesson=intro') ?>">
                        Review Learning Materials
                    </a>
                    <button class="btn btn-primary btn-lg" type="submit">
                        Submit Module Assessment &rarr;
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php $ictJsVer = @filemtime(__DIR__ . '/public/assets/js/ict-hub.js') ?: '1'; ?>
<script src="<?= Response::asset('js/ict-hub.js') ?>?v=<?= $ictJsVer ?>"></script>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
