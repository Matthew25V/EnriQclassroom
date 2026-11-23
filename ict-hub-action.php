<?php
/**
 * ICT Literacy Learning Hub Action Dispatcher
 * Handles authenticated POST actions for diagnostics, lessons, activities, and assessments.
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use EnriKlassroom\Controllers\IctHubController;

IctHubController::handleAction();
