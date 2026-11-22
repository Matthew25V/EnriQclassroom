<?php
/**
 * Automated Assessment Grading Endpoint
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/Quiz.php';
require_once __DIR__ . '/models/QuizQuestion.php';
require_once __DIR__ . '/models/QuizAttempt.php';
require_once __DIR__ . '/models/AssessmentResult.php';
require_once __DIR__ . '/models/LearningRecommendation.php';
require_once __DIR__ . '/models/LearningCategory.php';
require_once __DIR__ . '/models/LearningModule.php';
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/middleware/RateLimiter.php';
require_once __DIR__ . '/services/RecommendationService.php';
require_once __DIR__ . '/services/QuizGradingService.php';
require_once __DIR__ . '/controllers/AssessmentController.php';

use EnriKlassroom\Controllers\AssessmentController;

AssessmentController::processQuiz();

