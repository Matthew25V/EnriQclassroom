<?php
/**
 * ICT Literacy Learning Hub Application Service
 * Handles hub progress aggregation, diagnostic evaluation, lesson completion,
 * hands-on activity validation, and transactional assessment grading.
 */

declare(strict_types=1);

namespace EnriKlassroom\Services;

use EnriKlassroom\Config\Database;
use EnriKlassroom\Models\IctHubProgress;
use EnriKlassroom\Models\AuditLog;
use Exception;
use InvalidArgumentException;
use RuntimeException;

class IctHubService
{
    /**
     * Compute deterministic completion metrics for a single module
     */
    public static function computeModuleMetrics(?array $progressRow, bool $hasAssessmentAttempt = false): array
    {
        $lessonKeys = IctHubCurriculum::getLessonKeys();
        $totalLessons = count($lessonKeys);

        if ($progressRow === null) {
            return [
                'status'                 => 'not_started',
                'status_label'           => 'Not Started',
                'action_label'           => 'Start Module',
                'progress_pct'           => 0,
                'diagnostic_completed'   => false,
                'diagnostic_score'       => 0,
                'diagnostic_total'       => 4,
                'lessons_completed'      => [],
                'lessons_done'           => 0,
                'total_lessons'          => $totalLessons,
                'activity_completed'     => false,
                'activity_score'         => 0,
                'activity_state'         => [],
                'assessment_passed'      => false,
                'has_assessment_attempt' => $hasAssessmentAttempt,
                'best_assessment_score'  => 0.0,
                'is_completed'           => false,
            ];
        }

        $diagCompleted = !empty($progressRow['diagnostic_completed']);
        $completedLessons = array_values(array_intersect($progressRow['lessons_completed'] ?? [], $lessonKeys));
        $lessonsDone = count($completedLessons);
        $actCompleted = !empty($progressRow['activity_completed']);
        $assessPassed = !empty($progressRow['assessment_passed']);
        $bestScore = (float)($progressRow['best_assessment_score'] ?? 0.0);
        $hasAttempt = $hasAssessmentAttempt || $assessPassed || $bestScore > 0;

        $pct = 0;
        if ($diagCompleted) {
            $pct += 15;
        }
        $pct += (int)round(($lessonsDone / max(1, $totalLessons)) * 40);
        if ($actCompleted) {
            $pct += 20;
        }
        if ($assessPassed) {
            $pct += 25;
        } elseif ($hasAttempt) {
            $pct += 10;
        }
        $pct = min(100, $pct);

        $isCompleted = ($diagCompleted && $lessonsDone >= $totalLessons && $actCompleted && $assessPassed);

        if ($isCompleted) {
            $status = 'completed';
            $statusLabel = 'Completed';
            $actionLabel = 'Review Module';
        } elseif (($progressRow['status'] ?? 'not_started') !== 'not_started' || $pct > 0 || $diagCompleted || $lessonsDone > 0 || $actCompleted || $hasAttempt) {
            $status = 'in_progress';
            $statusLabel = 'In Progress';
            $actionLabel = 'Continue Learning';
        } else {
            $status = 'not_started';
            $statusLabel = 'Not Started';
            $actionLabel = 'Start Module';
        }

        return [
            'status'                 => $status,
            'status_label'           => $statusLabel,
            'action_label'           => $actionLabel,
            'progress_pct'           => $pct,
            'diagnostic_completed'   => $diagCompleted,
            'diagnostic_score'       => (int)($progressRow['diagnostic_score'] ?? 0),
            'diagnostic_total'       => (int)($progressRow['diagnostic_total'] ?? 4) ?: 4,
            'lessons_completed'      => $completedLessons,
            'lessons_done'           => $lessonsDone,
            'total_lessons'          => $totalLessons,
            'activity_completed'     => $actCompleted,
            'activity_score'         => (int)($progressRow['activity_score'] ?? 0),
            'activity_state'         => $progressRow['activity_state'] ?? [],
            'assessment_passed'      => $assessPassed,
            'has_assessment_attempt' => $hasAttempt,
            'best_assessment_score'  => $bestScore,
            'is_completed'           => $isCompleted,
        ];
    }

    /**
     * Aggregate Overview cards + overall student learning progress
     */
    public static function getHubOverview(int $userId): array
    {
        $progressMap = IctHubProgress::getAllForUser($userId);
        $assessStats = IctHubProgress::getAssessmentStatsForUser($userId);
        $rawModules = IctHubCurriculum::getModules();

        $modules = [];
        $modulesStarted = 0;
        $modulesCompleted = 0;
        $lessonsCompleted = 0;
        $totalLessons = 0;
        $activitiesCompleted = 0;
        $assessmentsPassed = 0;
        $totalPctSum = 0;
        $attemptedScores = [];

        foreach ($rawModules as $key => $rawMod) {
            $publicMod = IctHubCurriculum::getPublicModule($key);
            $hasAttempt = isset($assessStats[$key]) && $assessStats[$key]['attempt_count'] > 0;
            $metrics = self::computeModuleMetrics($progressMap[$key] ?? null, $hasAttempt);

            $publicMod['metrics'] = $metrics;
            $publicMod['attempt_count'] = $assessStats[$key]['attempt_count'] ?? 0;
            $modules[] = $publicMod;

            if ($metrics['status'] !== 'not_started') {
                $modulesStarted++;
            }
            if ($metrics['is_completed']) {
                $modulesCompleted++;
            }
            $lessonsCompleted += $metrics['lessons_done'];
            $totalLessons += $metrics['total_lessons'];
            if ($metrics['activity_completed']) {
                $activitiesCompleted++;
            }
            if ($metrics['assessment_passed']) {
                $assessmentsPassed++;
            }
            if ($hasAttempt) {
                $attemptedScores[] = $assessStats[$key]['best_percentage'];
            }
            $totalPctSum += $metrics['progress_pct'];
        }

        $totalModules = count($modules);
        $overallProgress = $totalModules > 0 ? (int)round($totalPctSum / $totalModules) : 0;
        $avgScore = !empty($attemptedScores)
            ? round(array_sum($attemptedScores) / count($attemptedScores), 1)
            : null;

        return [
            'modules' => $modules,
            'summary' => [
                'modules_started'         => $modulesStarted,
                'modules_completed'       => $modulesCompleted,
                'total_modules'           => $totalModules,
                'lessons_completed'       => $lessonsCompleted,
                'total_lessons'           => $totalLessons,
                'activities_completed'    => $activitiesCompleted,
                'total_activities'        => $totalModules,
                'assessments_passed'      => $assessmentsPassed,
                'total_assessments'       => $totalModules,
                'overall_progress'        => $overallProgress,
                'average_assessment_score'=> $avgScore,
            ],
        ];
    }

    /**
     * Load sanitized workspace data & real user progress for a module page
     */
    public static function getModuleWorkspace(int $userId, string $moduleKey): array
    {
        $publicMod = IctHubCurriculum::getPublicModule($moduleKey);
        if (!$publicMod) {
            throw new InvalidArgumentException("Unknown ICT module: {$moduleKey}");
        }

        $progressRow = IctHubProgress::getForUserAndModule($userId, $moduleKey);
        $latestDiagnostic = IctHubProgress::getLatestDiagnostic($userId, $moduleKey);
        $latestActivity = IctHubProgress::getLatestActivity($userId, $moduleKey);
        $latestAssessment = IctHubProgress::getLatestAssessment($userId, $moduleKey);
        $assessmentHistory = IctHubProgress::getAssessmentHistory($userId, $moduleKey, 5);

        $metrics = self::computeModuleMetrics($progressRow, $latestAssessment !== null);

        return [
            'module'             => $publicMod,
            'metrics'            => $metrics,
            'latest_diagnostic'  => $latestDiagnostic,
            'latest_activity'    => $latestActivity,
            'latest_assessment'  => $latestAssessment,
            'assessment_history' => $assessmentHistory,
        ];
    }

    /**
     * Mark a module started explicitly
     */
    public static function startModule(int $userId, string $moduleKey): array
    {
        if (!IctHubCurriculum::isValidModuleKey($moduleKey)) {
            throw new InvalidArgumentException("Invalid module key.");
        }

        $row = IctHubProgress::ensureStarted($userId, $moduleKey);
        AuditLog::record($userId, 'ICT_MODULE_STARTED', 'ICT_MODULE', null, "Started ICT module: {$moduleKey}");
        return self::computeModuleMetrics($row);
    }

    /**
     * Evaluate diagnostic knowledge check (low-stakes readiness baseline)
     */
    public static function submitDiagnostic(int $userId, string $moduleKey, array $submittedAnswers): array
    {
        $module = IctHubCurriculum::getModule($moduleKey);
        if (!$module) {
            throw new InvalidArgumentException("Invalid module key.");
        }

        $questions = $module['diagnostic'];
        $total = count($questions);
        $score = 0;
        $gradedAnswers = [];

        foreach ($questions as $q) {
            $qId = $q['id'];
            $rawAnswer = isset($submittedAnswers[$qId]) ? trim((string)$submittedAnswers[$qId]) : '';
            $isCorrect = self::evaluateAnswer($q, $rawAnswer);
            if ($isCorrect) {
                $score++;
            }

            $gradedAnswers[] = [
                'id'               => $qId,
                'question_text'    => $q['question_text'],
                'question_type'    => $q['question_type'],
                'submitted_answer' => $rawAnswer,
                'correct_answer'   => $q['correct_answer'],
                'is_correct'       => $isCorrect,
                'insight'          => $q['insight'],
            ];
        }

        $percentage = $total > 0 ? round(($score / $total) * 100, 2) : 0.0;
        if ($percentage >= 75) {
            $familiarityLevel = 'Confident';
        } elseif ($percentage >= 50) {
            $familiarityLevel = 'Developing';
        } else {
            $familiarityLevel = 'Beginner';
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $diagId = IctHubProgress::recordDiagnostic(
                $userId,
                $moduleKey,
                $familiarityLevel,
                $score,
                $total,
                $percentage,
                $gradedAnswers
            );

            $current = IctHubProgress::ensureStarted($userId, $moduleKey);
            $newStatus = self::resolveModuleStatus($current, true, null, null, null);

            IctHubProgress::saveProgress($userId, $moduleKey, [
                'status'               => $newStatus,
                'diagnostic_completed' => true,
                'diagnostic_score'     => $score,
                'diagnostic_total'     => $total,
            ]);

            AuditLog::record(
                $userId,
                'ICT_DIAGNOSTIC_COMPLETED',
                'ICT_DIAGNOSTIC',
                $diagId,
                "Completed diagnostic for '{$module['title']}' ({$score}/{$total} - {$familiarityLevel})"
            );

            $pdo->commit();

            return [
                'diagnostic_id'     => $diagId,
                'familiarity_level' => $familiarityLevel,
                'score'             => $score,
                'total_questions'   => $total,
                'percentage'        => $percentage,
                'answers'           => $gradedAnswers,
            ];
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new RuntimeException("Unable to save diagnostic check: " . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Mark a lesson section completed and recompute module progress
     */
    public static function completeLesson(int $userId, string $moduleKey, string $lessonKey): array
    {
        if (!IctHubCurriculum::isValidModuleKey($moduleKey)) {
            throw new InvalidArgumentException("Invalid module key.");
        }
        $validLessons = IctHubCurriculum::getLessonKeys();
        if (!in_array($lessonKey, $validLessons, true)) {
            throw new InvalidArgumentException("Invalid lesson section key: {$lessonKey}");
        }

        $current = IctHubProgress::ensureStarted($userId, $moduleKey);
        $lessonsCompleted = $current['lessons_completed'] ?? [];
        if (!in_array($lessonKey, $lessonsCompleted, true)) {
            $lessonsCompleted[] = $lessonKey;
        }
        $lessonsCompleted = array_values(array_intersect($validLessons, $lessonsCompleted));

        $newStatus = self::resolveModuleStatus($current, null, $lessonsCompleted, null, null);

        IctHubProgress::saveProgress($userId, $moduleKey, [
            'status'            => $newStatus,
            'lessons_completed' => $lessonsCompleted,
        ]);

        $updated = IctHubProgress::getForUserAndModule($userId, $moduleKey);
        $hasAssess = !empty(IctHubProgress::getLatestAssessment($userId, $moduleKey));
        $metrics = self::computeModuleMetrics($updated, $hasAssess);

        AuditLog::record($userId, 'ICT_LESSON_COMPLETED', 'ICT_MODULE', null, "Completed lesson '{$lessonKey}' in '{$moduleKey}'");

        // Determine next lesson in order
        $currentIdx = array_search($lessonKey, $validLessons, true);
        $nextLesson = ($currentIdx !== false && isset($validLessons[$currentIdx + 1]))
            ? $validLessons[$currentIdx + 1]
            : null;

        return [
            'metrics'     => $metrics,
            'next_lesson' => $nextLesson,
        ];
    }

    /**
     * Server-side validation of each module's 3 hands-on activity tasks
     */
    public static function submitActivity(int $userId, string $moduleKey, array $payload): array
    {
        $module = IctHubCurriculum::getModule($moduleKey);
        if (!$module) {
            throw new InvalidArgumentException("Invalid module key.");
        }

        $taskResults = [];
        $stateToSave = [];

        if ($moduleKey === 'word-processing') {
            $bold = !empty($payload['fmt_bold']);
            $center = !empty($payload['fmt_center']);
            $heading = !empty($payload['fmt_heading']);
            $bullets = !empty($payload['fmt_bullets']);
            $t1Pass = ($bold && $center && $heading && $bullets);

            $taskResults[] = [
                'id'       => 'wp_task_1',
                'title'    => 'Task 1: Document Formatting Workbench',
                'passed'   => $t1Pass,
                'feedback' => $t1Pass
                    ? 'Great work! Bold title, Center alignment, Section Heading style, and Bulleted list are all applied cleanly.'
                    : 'Ensure all 4 formatting controls (Bold Title, Center Align Title, Heading Style, and Bullet List) are toggled ON.',
            ];

            $matches = is_array($payload['matches'] ?? null) ? $payload['matches'] : [];
            $t2Pass = true;
            foreach ($module['activity']['tool_matches'] as $item) {
                $ans = trim((string)($matches[$item['id']] ?? ''));
                if ($ans !== $item['answer']) {
                    $t2Pass = false;
                }
            }
            $taskResults[] = [
                'id'       => 'wp_task_2',
                'title'    => 'Task 2: Essential Tool Matching',
                'passed'   => $t2Pass,
                'feedback' => $t2Pass
                    ? 'All three Microsoft Word tools matched accurately.'
                    : 'Review your tool matches for Tables, Image Wrapping, and PDF Export.',
            ];

            $seq = is_array($payload['seq'] ?? null) ? array_values($payload['seq']) : [];
            $expectedSeq = $module['activity']['sequence_correct'];
            $t3Pass = (count($seq) === count($expectedSeq));
            if ($t3Pass) {
                foreach ($expectedSeq as $idx => $expectedTitle) {
                    if (trim((string)($seq[$idx] ?? '')) !== $expectedTitle) {
                        $t3Pass = false;
                        break;
                    }
                }
            }
            $taskResults[] = [
                'id'       => 'wp_task_3',
                'title'    => 'Task 3: Logical Document Structure Sequence',
                'passed'   => $t3Pass,
                'feedback' => $t3Pass
                    ? 'Correct top-to-bottom document outline order!'
                    : 'Arrange sections from top to bottom: Title & Header -> Intro Paragraph -> Table & Diagram -> Conclusion & Footer.',
            ];

            $stateToSave = [
                'fmt_bold'    => $bold,
                'fmt_center'  => $center,
                'fmt_heading' => $heading,
                'fmt_bullets' => $bullets,
                'matches'     => $matches,
                'seq'         => $seq,
            ];
        } elseif ($moduleKey === 'database-applications') {
            $anatomy = is_array($payload['anatomy'] ?? null) ? $payload['anatomy'] : [];
            $t1Pass = (
                trim((string)($anatomy['primary_key_field'] ?? '')) === 'Student_ID' &&
                trim((string)($anatomy['field_def'] ?? '')) === 'vertical_column' &&
                trim((string)($anatomy['record_def'] ?? '')) === 'horizontal_row'
            );
            $taskResults[] = [
                'id'       => 'db_task_1',
                'title'    => 'Task 1: Database Table Anatomy Identification',
                'passed'   => $t1Pass,
                'feedback' => $t1Pass
                    ? 'Correct! Student_ID is the unique Primary Key, Fields are columns, and Records are rows.'
                    : 'Check your Table Anatomy selections: Primary Key must uniquely identify rows (Student_ID), Fields are vertical columns, and Records are horizontal rows.',
            ];

            $qGrade = trim((string)($payload['query_grade'] ?? ''));
            $qStrand = trim((string)($payload['query_strand'] ?? ''));
            $qCount = trim((string)($payload['query_count'] ?? ''));
            $t2Pass = ($qGrade === 'Grade 11' && $qStrand === 'ICT' && (int)$qCount === 2);
            $taskResults[] = [
                'id'       => 'db_task_2',
                'title'    => 'Task 2: Live Database Query Filter Exercise',
                'passed'   => $t2Pass,
                'feedback' => $t2Pass
                    ? 'Query verified! Filtering Grade 11 + ICT accurately retrieves 2 matching student records.'
                    : 'Set the query filters to Grade 11 and ICT, inspect the filtered rows, and confirm how many records match (2 records).',
            ];

            $matches = is_array($payload['matches'] ?? null) ? $payload['matches'] : [];
            $t3Pass = true;
            foreach ($module['activity']['object_matches'] as $item) {
                $ans = trim((string)($matches[$item['id']] ?? ''));
                if ($ans !== $item['answer']) {
                    $t3Pass = false;
                }
            }
            $taskResults[] = [
                'id'       => 'db_task_3',
                'title'    => 'Task 3: Access Object Roles (Form, Report, Query)',
                'passed'   => $t3Pass,
                'feedback' => $t3Pass
                    ? 'Spot-on! Forms assist data entry, Queries filter criteria, and Reports format printouts.'
                    : 'Double-check which Access object serves data entry (Form), filtering (Query), and printable summaries (Report).',
            ];

            $stateToSave = [
                'anatomy'      => $anatomy,
                'query_grade'  => $qGrade,
                'query_strand' => $qStrand,
                'query_count'  => $qCount,
                'matches'      => $matches,
            ];
        } else {
            // web-designing
            $matches = is_array($payload['matches'] ?? null) ? $payload['matches'] : [];
            $t1Pass = true;
            foreach ($module['activity']['tool_matches'] as $item) {
                $ans = trim((string)($matches[$item['id']] ?? ''));
                if ($ans !== $item['answer']) {
                    $t1Pass = false;
                }
            }
            $taskResults[] = [
                'id'       => 'web_task_1',
                'title'    => 'Task 1: Web Tools & Technologies Matcher',
                'passed'   => $t1Pass,
                'feedback' => $t1Pass
                    ? 'All four roles (HTML, CSS, JavaScript, and Visual Studio Code) matched accurately!'
                    : 'Review your matches for HTML (structure), CSS (styling), JavaScript (behavior), and VS Code (code editor).',
            ];

            $layerHtml = !empty($payload['layer_html']);
            $layerCss = !empty($payload['layer_css']);
            $layerJs = !empty($payload['layer_js']);
            $viewportTested = !empty($payload['viewport_tested']);
            $t2Pass = ($layerHtml && $layerCss && $layerJs && $viewportTested);
            $taskResults[] = [
                'id'       => 'web_task_2',
                'title'    => 'Task 2: Live VS Code Structure, Style & Script Explorer',
                'passed'   => $t2Pass,
                'feedback' => $t2Pass
                    ? 'Confirmed! You enabled HTML structure, CSS styling, JavaScript interactivity, and previewed responsive layout changes.'
                    : 'Enable HTML Structure, CSS Styling, JavaScript Interactivity, and switch the Mobile/Desktop viewport preview toggle at least once.',
            ];

            $uxAns = trim((string)($payload['ux_answer'] ?? ''));
            $t3Pass = ($uxAns === $module['activity']['ux_question']['answer']);
            $taskResults[] = [
                'id'       => 'web_task_3',
                'title'    => 'Task 3: Responsive Design & UX Decision',
                'passed'   => $t3Pass,
                'feedback' => $t3Pass
                    ? 'Excellent UX judgment! Reflowing into a vertical column preserves readable text on phones without sideways scrolling.'
                    : 'Think about how Flexbox/responsive CSS keeps text legible and avoids sideways scrolling on narrow phone screens.',
            ];

            $stateToSave = [
                'matches'         => $matches,
                'layer_html'      => $layerHtml,
                'layer_css'       => $layerCss,
                'layer_js'        => $layerJs,
                'viewport_tested' => $viewportTested,
                'ux_answer'       => $uxAns,
            ];
        }

        $totalTasks = count($taskResults);
        $tasksCompleted = 0;
        foreach ($taskResults as $tr) {
            if ($tr['passed']) {
                $tasksCompleted++;
            }
        }
        $scorePct = $totalTasks > 0 ? round(($tasksCompleted / $totalTasks) * 100, 2) : 0.0;
        $isCompleted = ($tasksCompleted === $totalTasks);

        $stateToSave['task_results'] = $taskResults;

        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $subId = IctHubProgress::recordActivity(
                $userId,
                $moduleKey,
                $tasksCompleted,
                $totalTasks,
                $scorePct,
                $stateToSave,
                $isCompleted
            );

            $current = IctHubProgress::ensureStarted($userId, $moduleKey);
            $wasCompleted = !empty($current['activity_completed']);
            $finalCompleted = $wasCompleted || $isCompleted;
            $finalScore = max((int)($current['activity_score'] ?? 0), (int)round($scorePct));

            $newStatus = self::resolveModuleStatus($current, null, null, $finalCompleted, null);

            IctHubProgress::saveProgress($userId, $moduleKey, [
                'status'             => $newStatus,
                'activity_completed' => $finalCompleted,
                'activity_score'     => $finalScore,
                'activity_state'     => $stateToSave,
            ]);

            AuditLog::record(
                $userId,
                'ICT_ACTIVITY_SUBMITTED',
                'ICT_ACTIVITY',
                $subId,
                "Submitted hands-on activity for '{$module['title']}' ({$tasksCompleted}/{$totalTasks} tasks passed)"
            );

            $pdo->commit();

            return [
                'submission_id'    => $subId,
                'tasks_completed'  => $tasksCompleted,
                'total_tasks'      => $totalTasks,
                'score_percentage' => $scorePct,
                'is_completed'     => $isCompleted,
                'task_results'     => $taskResults,
            ];
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new RuntimeException("Unable to evaluate hands-on activity: " . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Evaluate and persist a formal end-of-module assessment inside a DB transaction
     */
    public static function submitAssessment(int $userId, string $moduleKey, array $submittedAnswers): array
    {
        $module = IctHubCurriculum::getModule($moduleKey);
        if (!$module) {
            throw new InvalidArgumentException("Invalid module key.");
        }

        $questions = $module['assessment'];
        $total = count($questions);
        $score = 0;
        $gradedAnswers = [];

        foreach ($questions as $q) {
            $qId = $q['id'];
            $rawAnswer = isset($submittedAnswers[$qId]) ? trim((string)$submittedAnswers[$qId]) : '';
            $isCorrect = self::evaluateAnswer($q, $rawAnswer);
            if ($isCorrect) {
                $score++;
            }

            $gradedAnswers[] = [
                'id'               => $qId,
                'question_text'    => $q['question_text'],
                'question_type'    => $q['question_type'],
                'objective_ref'    => $q['objective_ref'] ?? '',
                'submitted_answer' => $rawAnswer,
                'correct_answer'   => $q['correct_answer'],
                'is_correct'       => $isCorrect,
                'explanation'      => $q['explanation'],
            ];
        }

        $percentage = $total > 0 ? round(($score / $total) * 100, 2) : 0.0;
        $passingScore = IctHubCurriculum::PASSING_SCORE;
        $passed = ($percentage >= $passingScore);
        $status = $passed ? 'passed' : 'needs_review';

        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $attemptId = IctHubProgress::recordAssessment(
                $userId,
                $moduleKey,
                $score,
                $total,
                $percentage,
                $passingScore,
                $status,
                $gradedAnswers
            );

            $current = IctHubProgress::ensureStarted($userId, $moduleKey);
            $prevPassed = !empty($current['assessment_passed']);
            $finalPassed = $prevPassed || $passed;
            $bestScore = max((float)($current['best_assessment_score'] ?? 0.0), $percentage);

            $newStatus = self::resolveModuleStatus($current, null, null, null, $finalPassed);

            IctHubProgress::saveProgress($userId, $moduleKey, [
                'status'                => $newStatus,
                'assessment_passed'     => $finalPassed,
                'best_assessment_score' => $bestScore,
            ]);

            AuditLog::record(
                $userId,
                'ICT_ASSESSMENT_COMPLETED',
                'ICT_ASSESSMENT',
                $attemptId,
                "Completed module assessment for '{$module['title']}' ({$score}/{$total}, {$percentage}% - {$status})"
            );

            $pdo->commit();

            return [
                'attempt_id'      => $attemptId,
                'score'           => $score,
                'total_questions' => $total,
                'percentage'      => $percentage,
                'passing_score'   => $passingScore,
                'passed'          => $passed,
                'status'          => $status,
                'answers'         => $gradedAnswers,
            ];
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new RuntimeException("Unable to grade assessment: " . $e->getMessage(), 0, $e);
        }
    }

    private static function evaluateAnswer(array $question, string $submittedAnswer): bool
    {
        if ($submittedAnswer === '') {
            return false;
        }

        $type = $question['question_type'];
        $correct = trim((string)$question['correct_answer']);

        if ($type === 'identification') {
            $normSubmitted = preg_replace('/\s+/', ' ', mb_strtolower($submittedAnswer));
            $normCorrect = preg_replace('/\s+/', ' ', mb_strtolower($correct));
            if ($normSubmitted === $normCorrect) {
                return true;
            }
            foreach ($question['acceptable_answers'] ?? [] as $alt) {
                $normAlt = preg_replace('/\s+/', ' ', mb_strtolower(trim((string)$alt)));
                if ($normSubmitted === $normAlt) {
                    return true;
                }
            }
            return false;
        }

        return strcasecmp($submittedAnswer, $correct) === 0;
    }

    private static function resolveModuleStatus(
        array $current,
        ?bool $diagOverride,
        ?array $lessonsOverride,
        ?bool $actOverride,
        ?bool $assessOverride
    ): string {
        $diag = $diagOverride ?? !empty($current['diagnostic_completed']);
        $lessons = $lessonsOverride ?? ($current['lessons_completed'] ?? []);
        $act = $actOverride ?? !empty($current['activity_completed']);
        $assess = $assessOverride ?? !empty($current['assessment_passed']);

        $validLessonCount = count(array_intersect($lessons, IctHubCurriculum::getLessonKeys()));
        if ($diag && $validLessonCount >= count(IctHubCurriculum::getLessonKeys()) && $act && $assess) {
            return 'completed';
        }

        return 'in_progress';
    }
}
