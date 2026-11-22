<?php
/**
 * Recommendation Controller
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\LearningRecommendation;
use EnriKlassroom\Middleware\AuthMiddleware;

class RecommendationController
{
    /**
     * Mark a recommendation as completed by the student
     */
    public static function markCompleted(int $recId): void
    {
        AuthMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Response::redirect('student-dashboard.php');
        }

        LearningRecommendation::markCompleted($recId, Auth::id());
        Session::setFlash('success', 'Recommendation marked as completed. Keep up the great work!');
        Response::redirect('student-dashboard.php');
    }
}

