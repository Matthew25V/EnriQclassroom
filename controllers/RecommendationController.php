<?php
/**
 * Recommendation Controller
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

require_once dirname(__DIR__) . '/middleware/RoleMiddleware.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\LearningRecommendation;
use EnriKlassroom\Middleware\RoleMiddleware;

class RecommendationController
{
    /**
     * Mark a recommendation as completed by the student
     */
    public static function markCompleted(int $recId): void
    {
        RoleMiddleware::handle('shs_student');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token expired or invalid. Please try again.');
            Response::redirect('student-dashboard.php');
        }

        if ($recId <= 0) {
            Session::setFlash('error', 'Invalid learning recommendation selected.');
            Response::redirect('student-dashboard.php');
        }

        LearningRecommendation::markCompleted($recId, Auth::id());
        Session::setFlash('success', 'Recommendation marked as completed. Keep up the great work!');
        Response::redirect('student-dashboard.php');
    }
}

