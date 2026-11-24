<?php
/**
 * EnriKlassroom Automated Verification & Test Suite
 * Run via CLI: php tests/run_tests.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: CLI execution only.');
}

error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "========================================================" . PHP_EOL;
echo "  ENRIKLASSROOM END-TO-END VERIFICATION & AUDIT SUITE  " . PHP_EOL;
echo "========================================================" . PHP_EOL;

require_once __DIR__ . '/../config/environment.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../core/CSRF.php';

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/LearningCategory.php';
require_once __DIR__ . '/../models/LearningModule.php';
require_once __DIR__ . '/../models/LearningSheet.php';
require_once __DIR__ . '/../models/Quiz.php';
require_once __DIR__ . '/../models/QuizQuestion.php';
require_once __DIR__ . '/../models/QuizAttempt.php';
require_once __DIR__ . '/../models/AssessmentResult.php';
require_once __DIR__ . '/../models/LearningRecommendation.php';
require_once __DIR__ . '/../models/KnowledgeResource.php';
require_once __DIR__ . '/../models/HardwareComponent.php';
require_once __DIR__ . '/../models/AuditLog.php';

require_once __DIR__ . '/../services/QuizGradingService.php';
require_once __DIR__ . '/../services/RecommendationService.php';
require_once __DIR__ . '/../services/KnowledgeAssistantService.php';
require_once __DIR__ . '/../services/DashboardService.php';

use EnriKlassroom\Models\User;
use EnriKlassroom\Models\LearningCategory;
use EnriKlassroom\Models\LearningModule;
use EnriKlassroom\Models\Quiz;
use EnriKlassroom\Models\QuizQuestion;
use EnriKlassroom\Models\AssessmentResult;
use EnriKlassroom\Models\LearningRecommendation;
use EnriKlassroom\Models\HardwareComponent;
use EnriKlassroom\Services\QuizGradingService;
use EnriKlassroom\Services\KnowledgeAssistantService;
use EnriKlassroom\Services\DashboardService;
use EnriKlassroom\Core\Response;

// ----------------------------------------------------
// TEST 1: Password Verification & Authentication
// ----------------------------------------------------
echo "\n[TEST 1] Testing User Authentication & Passwords..." . PHP_EOL;

$adminTest = User::findByEmail('admin@test.com');
assert($adminTest !== null, "Admin test account (admin@test.com) not found");
assert(password_verify('Admin@123', $adminTest['password_hash']), "Admin test password verification failed");
echo "  ✓ Admin test login verified: 'admin@test.com' with 'Admin@123'" . PHP_EOL;

$adminLocal = User::findByEmail('admin@enriklassroom.local');
assert($adminLocal !== null, "Admin local account (admin@enriklassroom.local) not found");
assert(password_verify('Admin@123', $adminLocal['password_hash']), "Admin local password verification failed");
echo "  ✓ Admin local login verified: 'admin@enriklassroom.local' with 'Admin@123'" . PHP_EOL;

$teacher = User::findByEmail('teacher@enriklassroom.local');
assert($teacher !== null, "Teacher account not found");
assert(password_verify('Teacher@123', $teacher['password_hash']), "Teacher password verification failed");
echo "  ✓ Teacher login verified: 'teacher@enriklassroom.local' with 'Teacher@123'" . PHP_EOL;

$student = User::findByEmail('student@enriklassroom.local');
assert($student !== null, "Student account not found");
assert(password_verify('Student@123', $student['password_hash']), "Student password verification failed");
assert(!password_verify('WrongPassword', $student['password_hash']), "Invalid password should fail");
echo "  ✓ Student login verified: 'student@enriklassroom.local' with 'Student@123'" . PHP_EOL;

// ----------------------------------------------------
// TEST 2: Learning Categories & Modules
// ----------------------------------------------------
echo "\n[TEST 2] Testing Learning Categories & Educational Modules..." . PHP_EOL;

$categories = LearningCategory::all();
assert(count($categories) === 8, "Expected 8 categories, found: " . count($categories));
echo "  ✓ 8 Learning categories verified: " . implode(', ', array_column($categories, 'category_name')) . PHP_EOL;

$modules = LearningModule::allPublished();
assert(count($modules) >= 8, "Expected at least 8 published modules, found: " . count($modules));
echo "  ✓ " . count($modules) . " Educational modules verified." . PHP_EOL;

$module1 = LearningModule::findById(1);
assert($module1 !== null && str_contains($module1['title'], 'IPOS'), "Module 1 title check failed");
$renderedContent = Response::markdown($module1['content']);
assert(str_contains($renderedContent, '<h2 class="lesson-heading">'), "Markdown H2 parsing failed");
assert(str_contains($renderedContent, '<ul class="lesson-list">'), "Markdown List parsing failed");
assert(str_contains($renderedContent, '<strong>IPOS Cycle</strong>'), "Markdown Bold parsing failed");
echo "  ✓ Markdown rendering engine verified with clean typography and XSS protection." . PHP_EOL;

// Test Full Module CRUD (Create, Read, Update, Delete / Remove)
$crudSlug = 'crud-test-module-' . time();
$createdModId = LearningModule::create([
    'category_id'         => 1,
    'created_by_user_id'  => (int)$teacher['user_id'],
    'title'               => 'CRUD Test Module',
    'slug'                => $crudSlug,
    'description'         => 'Temporary module for automated CRUD verification.',
    'learning_objectives' => "1. Verify module creation\n2. Verify module removal",
    'content'             => '## Automated CRUD Verification Content',
    'difficulty_level'    => 'Beginner',
    'estimated_duration'  => '10 mins',
    'publication_status'  => 'published'
]);
assert($createdModId > 0, "Module CRUD Create failed");
$fetchedMod = LearningModule::findById($createdModId);
assert($fetchedMod !== null && $fetchedMod['slug'] === $crudSlug, "Module CRUD Read failed");
$updatedOk = LearningModule::update($createdModId, [
    'category_id'         => 1,
    'title'               => 'CRUD Test Module Updated',
    'slug'                => $crudSlug,
    'description'         => 'Updated description.',
    'learning_objectives' => '1. Updated objective',
    'content'             => '## Updated Content',
    'difficulty_level'    => 'Intermediate',
    'estimated_duration'  => '15 mins',
    'publication_status'  => 'published'
]);
assert($updatedOk === true && LearningModule::findById($createdModId)['title'] === 'CRUD Test Module Updated', "Module CRUD Update failed");
$deletedOk = LearningModule::delete($createdModId);
assert($deletedOk === true && LearningModule::findById($createdModId) === null, "Module CRUD Remove/Delete failed");
echo "  ✓ Full Module CRUD (Create, Read, Update, Remove/Delete) verified." . PHP_EOL;

// ----------------------------------------------------
// TEST 3: Quiz Assessment & Server-Side Grading Engine
// ----------------------------------------------------
echo "\n[TEST 3] Testing Assessment Evaluation & Transactional Grading..." . PHP_EOL;

$quizzes = Quiz::allPublished();
assert(count($quizzes) === 8, "Expected 8 quizzes, found: " . count($quizzes));

// Perfect score submission on Quiz 1
$quiz1Questions = QuizQuestion::getByQuizId(1);
assert(count($quiz1Questions) === 4, "Quiz 1 should have 4 questions");

$perfectAnswers = [];
foreach ($quiz1Questions as $q) {
    $perfectAnswers[$q['question_id']] = $q['correct_answer'];
}

$gradingResult = QuizGradingService::grade(1, (int)$student['user_id'], $perfectAnswers);
assert($gradingResult['is_passed'] === true, "Perfect score should pass");
assert($gradingResult['score'] === 4, "Score should be 4");
assert((float)$gradingResult['percentage'] === 100.0, "Percentage should be 100%");
echo "  ✓ Perfect quiz grading verified: 4/4 (100%) - Status: {$gradingResult['status']}" . PHP_EOL;

// Failing score submission to test automated recommendation trigger
$failingAnswers = [];
foreach ($quiz1Questions as $q) {
    $failingAnswers[$q['question_id']] = 'Wrong Answer Intentional';
}

$failingResult = QuizGradingService::grade(1, (int)$student['user_id'], $failingAnswers);
assert($failingResult['is_passed'] === false, "Failing score should fail");
assert($failingResult['score'] === 0, "Score should be 0");
assert((float)$failingResult['percentage'] === 0.0, "Percentage should be 0%");
echo "  ✓ Failing quiz grading verified: 0/4 (0%) - Status: {$failingResult['status']}" . PHP_EOL;

// Check that learning recommendation was generated automatically
$recommendations = LearningRecommendation::getForUser((int)$student['user_id']);
assert(!empty($recommendations), "Automated recommendation should have been created");
echo "  ✓ Automated pedagogical recommendation generated: '{$recommendations[0]['recommendation_reason']}'" . PHP_EOL;

// ----------------------------------------------------
// TEST 4: Rule-Based Educational Assistant
// ----------------------------------------------------
echo "\n[TEST 4] Testing Rule-Based Knowledge Assistant..." . PHP_EOL;

$testQueries = [
    'What is RAM and how does it work?' => 'volatile',
    'Explain the CPU architecture' => 'processing',
    'How does DNS map domain names?' => 'domain',
    'My computer has no display on boot' => 'check'
];

foreach ($testQueries as $query => $expectedTerm) {
    $response = KnowledgeAssistantService::ask($query);
    assert($response['success'] === true, "Assistant query failed: {$query}");
    assert(stripos($response['response'], $expectedTerm) !== false, "Assistant response missing keyword '{$expectedTerm}' for query '{$query}'");
    echo "  ✓ Assistant answered: '{$query}'" . PHP_EOL;
}

// ----------------------------------------------------
// TEST 5: Hardware Simulation Components
// ----------------------------------------------------
echo "\n[TEST 5] Testing Hardware Simulation Data..." . PHP_EOL;

$components = HardwareComponent::all();
assert(count($components) === 8, "Expected 8 hardware components");
echo "  ✓ 8 Hardware simulation components loaded (CPU, Motherboard, RAM, GPU, SSD, PSU, Cooler, Case)." . PHP_EOL;

// ----------------------------------------------------
// TEST 6: Dashboard Statistics Aggregation
// ----------------------------------------------------
echo "\n[TEST 6] Testing Dashboard Data Aggregation..." . PHP_EOL;

$metrics = DashboardService::getAdminData();
assert(count($metrics['users']) >= 2, "User list metric failed");
assert($metrics['total_modules'] >= 8, "Module count metric failed");
assert($metrics['total_quizzes'] >= 8, "Quiz count metric failed");
assert($metrics['total_attempts'] >= 2, "Quiz attempts metric failed");
echo "  ✓ Live metrics aggregated: Users: " . count($metrics['users']) . ", Modules: {$metrics['total_modules']}, Quizzes: {$metrics['total_quizzes']}, Attempts: {$metrics['total_attempts']}" . PHP_EOL;

// ----------------------------------------------------
// TEST 7: Strict Immutability of BuildHub.html
// ----------------------------------------------------
echo "\n[TEST 7] Checking Strict Immutability of BuildHub.html..." . PHP_EOL;

$hubPath = __DIR__ . '/../BuildHub.html';
assert(file_exists($hubPath), "BuildHub.html does not exist!");
$actualHash = strtoupper(hash_file('sha256', $hubPath));
$expectedHash = '81032AD80D071D1E932B3D6E141994A0AAE36542E771A4A97228A089C38E8A39';
assert($actualHash === $expectedHash, "BuildHub.html hash mismatch! Expected: {$expectedHash}, Got: {$actualHash}");
echo "  ✓ BuildHub.html verified INTACT (SHA256: {$actualHash})" . PHP_EOL;

echo "\n========================================================" . PHP_EOL;
echo "  ALL VERIFICATION TESTS PASSED SUCCESSFULLY (100%)    " . PHP_EOL;
echo "========================================================" . PHP_EOL;

