<?php
/**
 * Role-Based Dashboard Dispatcher
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Middleware\AuthMiddleware;

AuthMiddleware::handle();

$role = Auth::role();

switch ($role) {
    case 'shs_admin':
        Response::redirect('admin-dashboard.php');
        break;
    case 'ict_teacher':
        Response::redirect('teacher-dashboard.php');
        break;
    case 'shs_student':
    default:
        Response::redirect('student-dashboard.php');
        break;
}

