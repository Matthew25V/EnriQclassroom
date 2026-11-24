<?php
/**
 * Administrator Operations Controller
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\User;
use EnriKlassroom\Models\AuditLog;
use EnriKlassroom\Middleware\RoleMiddleware;

class AdminController
{
    /**
     * Update account status (active, inactive, suspended)
     */
    public static function updateStatus(): void
    {
        RoleMiddleware::handle('shs_admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token expired or invalid.');
            Response::redirect('admin-dashboard.php');
        }

        $userId = (int)($_POST['user_id'] ?? 0);
        $status = $_POST['status'] ?? 'active';
        $targetUser = $userId > 0 ? User::findById($userId) : null;

        if (!$userId || !in_array($status, ['active', 'inactive', 'suspended'], true) || $targetUser === null) {
            Session::setFlash('error', 'Invalid status update parameters.');
            Response::redirect('admin-dashboard.php');
        }

        // Prevent admin from locking out their own active account
        if ($userId === Auth::id() && $status !== 'active') {
            Session::setFlash('error', 'You cannot deactivate your own administrative account.');
            Response::redirect('admin-dashboard.php');
        }

        // Prevent deactivating the last active administrator account
        if ($targetUser['role_name'] === 'shs_admin' && $targetUser['account_status'] === 'active' && $status !== 'active' && User::countActiveAdmins() <= 1) {
            Session::setFlash('error', 'Cannot modify this administrator account: at least one active platform administrator must remain.');
            Response::redirect('admin-dashboard.php');
        }

        User::updateStatus($userId, $status);
        AuditLog::record(Auth::id(), 'USER_STATUS_UPDATED', 'USER', $userId, "Updated user ID {$userId} status to {$status}");

        Session::setFlash('success', "User account status updated to {$status}.");
        Response::redirect('admin-dashboard.php');
    }

    /**
     * Update user role
     */
    public static function updateRole(): void
    {
        RoleMiddleware::handle('shs_admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token expired or invalid.');
            Response::redirect('admin-dashboard.php');
        }

        $userId = (int)($_POST['user_id'] ?? 0);
        $roleId = (int)($_POST['role_id'] ?? 0);
        $targetUser = $userId > 0 ? User::findById($userId) : null;

        if (!$userId || !in_array($roleId, [1, 2, 3], true) || $targetUser === null) {
            Session::setFlash('error', 'Invalid role modification parameters.');
            Response::redirect('admin-dashboard.php');
        }

        // Prevent self-demotion if the admin is the sole administrator
        if ($userId === Auth::id() && $roleId !== 3) {
            Session::setFlash('error', 'You cannot remove your own administrative role.');
            Response::redirect('admin-dashboard.php');
        }

        // Prevent demoting the last active administrator account
        if ($targetUser['role_name'] === 'shs_admin' && $roleId !== 3 && $targetUser['account_status'] === 'active' && User::countActiveAdmins() <= 1) {
            Session::setFlash('error', 'Cannot modify this administrator account: at least one active platform administrator must remain.');
            Response::redirect('admin-dashboard.php');
        }

        User::updateRole($userId, $roleId);
        AuditLog::record(Auth::id(), 'USER_ROLE_UPDATED', 'USER', $userId, "Updated user ID {$userId} role to role_id {$roleId}");

        Session::setFlash('success', 'User authorization role updated successfully.');
        Response::redirect('admin-dashboard.php');
    }
}

