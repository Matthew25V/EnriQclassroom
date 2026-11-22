<?php
/**
 * Protected Learning Sheet Download Handler
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/LearningSheet.php';
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/controllers/LearningSheetController.php';

use EnriKlassroom\Core\Response;
use EnriKlassroom\Controllers\LearningSheetController;

$sheetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$sheetId) {
    Response::redirect('learning-sheets.php');
}

LearningSheetController::download($sheetId);

