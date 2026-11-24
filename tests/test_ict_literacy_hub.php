<?php
/**
 * ICT Literacy Learning Hub — Automated End-to-End Integration & Security Suite
 * Run via CLI: c:\xampp\php\php.exe tests/test_ict_literacy_hub.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: CLI execution only.');
}

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once dirname(__DIR__) . '/bootstrap.php';

use EnriKlassroom\Config\Database;
use EnriKlassroom\Models\User;
use EnriKlassroom\Models\IctHubProgress;
use EnriKlassroom\Services\IctHubCurriculum;
use EnriKlassroom\Services\IctHubService;

echo "=================================================================\n";
echo "  ICT LITERACY LEARNING HUB — E2E VERIFICATION & SECURITY AUDIT  \n";
echo "=================================================================\n\n";

$baseDir = dirname(__DIR__);
$appUrl = preg_replace('/\/index\.php$/i', '', rtrim(env('APP_URL', 'http://localhost/enriklassroom'), '/'));
$pdo = Database::pdo();

function ictAssert(bool $cond, string $label): void
{
    if (!$cond) {
        fwrite(STDERR, "  [FAIL] {$label}\n");
        exit(1);
    }
    echo "  [PASS] {$label}\n";
}

function ictHttp(string $url, string $method = 'GET', array $post = [], ?string $cookieFile = null): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    if ($cookieFile) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }

    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $hdrLen = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);

    return [
        'code'    => $code,
        'headers' => $resp ? substr($resp, 0, $hdrLen) : '',
        'body'    => $resp ? substr($resp, $hdrLen) : '',
    ];
}

function extractCsrf(string $html): string
{
    if (preg_match('/name=["\']csrf_token["\']\s+value=["\']([^"\']+)["\']/i', $html, $m)) {
        return $m[1];
    }
    return '';
}

// -----------------------------------------------------------------
// 1. PHP Syntax & Schema Verification
// -----------------------------------------------------------------
echo "--- 1. Syntax, Assets & Database Schema ---\n";
$filesToLint = [
    'database/migrate_ict_hub.php',
    'services/IctHubCurriculum.php',
    'models/IctHubProgress.php',
    'services/IctHubService.php',
    'controllers/IctHubController.php',
    'ict-literacy-hub.php',
    'ict-module.php',
    'ict-hub-action.php',
    'student-dashboard.php',
    'learning-hub.php',
    'services/DashboardService.php',
    'views/layouts/dashboard-sidebar.php',
];
foreach ($filesToLint as $rel) {
    $out = [];
    $code = 0;
    exec("c:\\xampp\\php\\php.exe -l \"{$baseDir}/{$rel}\"", $out, $code);
    ictAssert($code === 0, "PHP syntax clean: {$rel}");
}

$icons = ['ms-word.svg', 'ms-access.svg', 'vs-code.svg'];
foreach ($icons as $icon) {
    ictAssert(file_exists("{$baseDir}/public/assets/icons/{$icon}"), "Local SVG asset exists: {$icon}");
}

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
foreach (['ict_module_progress', 'ict_diagnostic_attempts', 'ict_activity_submissions', 'ict_assessment_attempts'] as $tbl) {
    ictAssert(in_array($tbl, $tables, true), "Database table verified: {$tbl}");
}

// -----------------------------------------------------------------
// 2. Unauthenticated Guard & Security Checks
// -----------------------------------------------------------------
echo "\n--- 2. Unauthenticated Guard & Answer Leak Checks ---\n";
foreach (['/ict-literacy-hub.php', '/ict-module.php?module=word-processing', '/ict-hub-action.php'] as $route) {
    $r = ictHttp($appUrl . $route);
    ictAssert($r['code'] === 302 && stripos($r['headers'], 'login.php') !== false, "Unauthenticated redirect to login: {$route}");
}

foreach (['word-processing', 'database-applications', 'web-designing'] as $mk) {
    $pub = IctHubCurriculum::getPublicModule($mk);
    foreach ($pub['diagnostic'] as $dq) {
        ictAssert(!isset($dq['correct_answer']) && !isset($dq['acceptable_answers']), "Public diagnostic stripped answer key ({$mk}: {$dq['id']})");
    }
    foreach ($pub['assessment'] as $aq) {
        ictAssert(!isset($aq['correct_answer']) && !isset($aq['acceptable_answers']), "Public assessment stripped answer key ({$mk}: {$aq['id']})");
    }
}

// -----------------------------------------------------------------
// 3. Create Isolated Ephemeral Test Students & Verify Full Journey
// -----------------------------------------------------------------
echo "\n--- 3. Live HTTP Authenticated Student E2E Journey & Data Isolation ---\n";
$uniq = time() . '_' . random_int(100, 999);
$emailA = "ict_test_a_{$uniq}@enriklassroom.local";
$emailB = "ict_test_b_{$uniq}@enriklassroom.local";
$testPass = 'TestPass@123';

$userIdA = User::createStudent([
    'full_name'   => 'ICT Test Student A',
    'email'       => $emailA,
    'password'    => $testPass,
    'grade_level' => 'Grade 11',
    'section'     => 'ICT-A',
]);
$userIdB = User::createStudent([
    'full_name'   => 'ICT Test Student B',
    'email'       => $emailB,
    'password'    => $testPass,
    'grade_level' => 'Grade 12',
    'section'     => 'ICT-B',
]);

$cookieA = tempnam(sys_get_temp_dir(), 'ict_a_');
$cookieB = tempnam(sys_get_temp_dir(), 'ict_b_');

try {
    // Login Student A
    $loginGetA = ictHttp($appUrl . '/login.php', 'GET', [], $cookieA);
    $csrfLoginA = extractCsrf($loginGetA['body']);
    ictAssert($csrfLoginA !== '', 'Retrieved login CSRF token for Student A');

    $loginPostA = ictHttp($appUrl . '/login.php', 'POST', [
        'email'      => $emailA,
        'password'   => $testPass,
        'csrf_token' => $csrfLoginA,
    ], $cookieA);
    ictAssert($loginPostA['code'] === 302 && stripos($loginPostA['headers'], 'dashboard.php') !== false, 'Student A logged in via POST');

    // Load ICT Literacy Hub Overview
    $hubResA = ictHttp($appUrl . '/ict-literacy-hub.php', 'GET', [], $cookieA);
    ictAssert($hubResA['code'] === 200, 'Loaded ict-literacy-hub.php (HTTP 200)');
    ictAssert(
        str_contains($hubResA['body'], 'Word Processing') &&
        str_contains($hubResA['body'], 'Database Applications') &&
        str_contains($hubResA['body'], 'Web Designing') &&
        str_contains($hubResA['body'], 'ms-word.svg') &&
        str_contains($hubResA['body'], 'ms-access.svg') &&
        str_contains($hubResA['body'], 'vs-code.svg'),
        'Hub overview renders all 3 modules & SVG icons'
    );
    ictAssert(str_contains($hubResA['body'], 'Overall Mastery: 0%'), 'Fresh Student A starts at 0% real progress');

    $csrfHubA = extractCsrf($hubResA['body']);
    ictAssert($csrfHubA !== '', 'Extracted session CSRF token from Hub page');

    // Verify CSRF protection blocks tampered POST requests
    $badCsrfRes = ictHttp($appUrl . '/ict-hub-action.php', 'POST', [
        'csrf_token' => 'invalid_token_12345',
        'action'     => 'start_module',
        'module_key' => 'word-processing',
    ], $cookieA);
    ictAssert($badCsrfRes['code'] === 302 && IctHubProgress::getForUserAndModule($userIdA, 'word-processing') === null, 'Invalid CSRF token rejected cleanly with zero DB mutation');

    // Verify assessment form hides answer keys before submission
    $wpAssessForm = ictHttp($appUrl . '/ict-module.php?module=word-processing&tab=assessment', 'GET', [], $cookieA);
    ictAssert($wpAssessForm['code'] === 200, 'Assessment page renders cleanly (HTTP 200)');
    ictAssert(stripos($wpAssessForm['body'], 'e.g., Justify') === false && stripos($wpAssessForm['body'], 'correct_answer') === false, 'Assessment page does not expose answer keys before submit');

    // Complete Full Learning Journey across ALL THREE Modules for Student A
    $activityPayloads = [
        'word-processing' => [
            'fmt_bold'    => '1',
            'fmt_center'  => '1',
            'fmt_heading' => '1',
            'fmt_bullets' => '1',
            'matches'     => [
                'match_table' => 'Insert Table',
                'match_wrap'  => 'Image & Text Wrapping',
                'match_pdf'   => 'Export as PDF',
            ],
            'seq'         => [
                'Document Title & Header',
                'Introductory Paragraph',
                'Data Comparison Table & Diagram',
                'Conclusion & Page Footer',
            ],
        ],
        'database-applications' => [
            'anatomy' => [
                'primary_key_field' => 'Student_ID',
                'field_def'         => 'vertical_column',
                'record_def'        => 'horizontal_row',
            ],
            'query_grade'  => 'Grade 11',
            'query_strand' => 'ICT',
            'query_count'  => '2',
            'matches'      => [
                'obj_form'   => 'Form',
                'obj_report' => 'Report',
                'obj_query'  => 'Query',
            ],
        ],
        'web-designing' => [
            'matches' => [
                'match_html'   => 'HTML',
                'match_css'    => 'CSS',
                'match_js'     => 'JavaScript',
                'match_vscode' => 'Visual Studio Code',
            ],
            'layer_html'      => '1',
            'layer_css'       => '1',
            'layer_js'        => '1',
            'viewport_tested' => '1',
            'ux_answer'       => 'Reflowing cards into a single stacked vertical column using responsive CSS / Flexbox wrap',
        ],
    ];

    foreach (['word-processing', 'database-applications', 'web-designing'] as $mk) {
        $rawMod = IctHubCurriculum::getModule($mk);

        // Start module
        ictHttp($appUrl . '/ict-hub-action.php', 'POST', [
            'csrf_token' => $csrfHubA,
            'action'     => 'start_module',
            'module_key' => $mk,
        ], $cookieA);

        // Submit diagnostic
        $diagAns = [];
        foreach ($rawMod['diagnostic'] as $dq) {
            $diagAns[$dq['id']] = $dq['correct_answer'];
        }
        ictHttp($appUrl . '/ict-hub-action.php', 'POST', [
            'csrf_token' => $csrfHubA,
            'action'     => 'submit_diagnostic',
            'module_key' => $mk,
            'answers'    => $diagAns,
        ], $cookieA);
        $diagRow = IctHubProgress::getLatestDiagnostic($userIdA, $mk);
        ictAssert($diagRow !== null && $diagRow['familiarity_level'] === 'Confident', "Diagnostic persisted for {$mk}");

        // Complete all 6 lessons
        foreach (IctHubCurriculum::getLessonKeys() as $lk) {
            ictHttp($appUrl . '/ict-hub-action.php', 'POST', [
                'csrf_token' => $csrfHubA,
                'action'     => 'complete_lesson',
                'module_key' => $mk,
                'lesson_key' => $lk,
            ], $cookieA);
        }

        // First test incomplete activity rejection (missing fields)
        ictHttp($appUrl . '/ict-hub-action.php', 'POST', [
            'csrf_token' => $csrfHubA,
            'action'     => 'submit_activity',
            'module_key' => $mk,
        ], $cookieA);
        $incompleteAct = IctHubProgress::getLatestActivity($userIdA, $mk);
        ictAssert($incompleteAct !== null && (int)$incompleteAct['is_completed'] === 0, "Incomplete hands-on activity accurately flagged incomplete for {$mk}");

        // Submit valid hands-on activity
        ictHttp($appUrl . '/ict-hub-action.php', 'POST', array_merge([
            'csrf_token' => $csrfHubA,
            'action'     => 'submit_activity',
            'module_key' => $mk,
        ], $activityPayloads[$mk]), $cookieA);
        $completeAct = IctHubProgress::getLatestActivity($userIdA, $mk);
        ictAssert($completeAct !== null && (int)$completeAct['is_completed'] === 1 && (int)$completeAct['tasks_completed'] === 3, "Valid hands-on activity verified (3/3) for {$mk}");

        // First submit failing assessment to test explanation & review handling
        $failAns = [];
        foreach ($rawMod['assessment'] as $aq) {
            $failAns[$aq['id']] = 'Incorrect test choice';
        }
        ictHttp($appUrl . '/ict-hub-action.php', 'POST', [
            'csrf_token' => $csrfHubA,
            'action'     => 'submit_assessment',
            'module_key' => $mk,
            'answers'    => $failAns,
        ], $cookieA);
        $failRow = IctHubProgress::getLatestAssessment($userIdA, $mk);
        ictAssert($failRow !== null && $failRow['status'] === 'needs_review' && (float)$failRow['percentage'] === 0.0, "Failing assessment graded 0% and flagged needs_review for {$mk}");

        $reviewPage = ictHttp($appUrl . "/ict-module.php?module={$mk}&tab=assessment&review=latest", 'GET', [], $cookieA);
        ictAssert(str_contains($reviewPage['body'], 'FEEDBACK &amp; EXPLANATION') && str_contains($reviewPage['body'], 'NEEDS FURTHER REVIEW'), "Feedback & explanation rendered for incorrect answers on {$mk}");

        // Submit passing assessment (all correct)
        $passAns = [];
        foreach ($rawMod['assessment'] as $aq) {
            $passAns[$aq['id']] = $aq['correct_answer'];
        }
        ictHttp($appUrl . '/ict-hub-action.php', 'POST', [
            'csrf_token' => $csrfHubA,
            'action'     => 'submit_assessment',
            'module_key' => $mk,
            'answers'    => $passAns,
        ], $cookieA);
        $passRow = IctHubProgress::getLatestAssessment($userIdA, $mk);
        ictAssert($passRow !== null && $passRow['status'] === 'passed' && (float)$passRow['percentage'] === 100.0, "Passing assessment persisted (100%) for {$mk}");
    }

    // Verify Hub Overview & Student Dashboard show 100% completion for Student A
    $hubAfterA = ictHttp($appUrl . '/ict-literacy-hub.php', 'GET', [], $cookieA);
    ictAssert(str_contains($hubAfterA['body'], 'Overall Mastery: 100%') && str_contains($hubAfterA['body'], '18 / 18'), 'Student A Hub displays 100% live mastery and 18/18 lessons completed');

    $dashResA = ictHttp($appUrl . '/student-dashboard.php', 'GET', [], $cookieA);
    ictAssert($dashResA['code'] === 200 && str_contains($dashResA['body'], '3 / 3 Modules Completed'), 'Student Dashboard reflects live 3/3 completed ICT Hub modules');

    // Student B Isolation Verification
    $loginGetB = ictHttp($appUrl . '/login.php', 'GET', [], $cookieB);
    $csrfLoginB = extractCsrf($loginGetB['body']);
    ictHttp($appUrl . '/login.php', 'POST', [
        'email'      => $emailB,
        'password'   => $testPass,
        'csrf_token' => $csrfLoginB,
    ], $cookieB);

    $hubResB = ictHttp($appUrl . '/ict-literacy-hub.php', 'GET', [], $cookieB);
    ictAssert($hubResB['code'] === 200 && str_contains($hubResB['body'], 'Overall Mastery: 0%') && str_contains($hubResB['body'], '0 / 18'), 'Student B is strictly isolated at 0% (never sees Student A progress)');

    echo "\n=================================================================\n";
    echo "  ALL ICT LITERACY LEARNING HUB CHECKS PASSED SUCCESSFULLY        \n";
    echo "=================================================================\n";
} finally {
    // Cleanup temporary test accounts & test records (ON DELETE CASCADE removes all ICT rows)
    $delStmt = $pdo->prepare("DELETE FROM users WHERE user_id IN (:idA, :idB)");
    $delStmt->execute(['idA' => $userIdA, 'idB' => $userIdB]);
    if (file_exists($cookieA)) @unlink($cookieA);
    if (file_exists($cookieB)) @unlink($cookieB);
}
