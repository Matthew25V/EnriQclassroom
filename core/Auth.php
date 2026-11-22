<?php
/**
 * Authentication and Role-Based Access Control (RBAC)
 */

declare(strict_types=1);

namespace EnriKlassroom\Core;

use EnriKlassroom\Config\Database;
use PDO;

class Auth
{
    private const SESSION_USER_ID = '_auth_user_id';
    private const SESSION_USER_ROLE = '_auth_user_role';
    private const SESSION_USER_DATA = '_auth_user_data';

    /**
     * Authenticate and log in user
     */
    public static function login(array $user): void
    {
        Session::start();
        Session::regenerate();

        Session::set(self::SESSION_USER_ID, (int)$user['user_id']);
        Session::set(self::SESSION_USER_ROLE, $user['role_name']);
        
        // Strip sensitive password hash before storing session data
        unset($user['password_hash']);
        Session::set(self::SESSION_USER_DATA, $user);

        // Update last login timestamp in database
        try {
            $pdo = Database::pdo();
            $stmt = $pdo->prepare("UPDATE users SET last_login_at = NOW() WHERE user_id = :id");
            $stmt->execute(['id' => $user['user_id']]);
        } catch (\Exception $e) {
            // Non-critical, continue
        }
    }

    /**
     * Log out user and destroy session
     */
    public static function logout(): void
    {
        Session::start();
        Session::remove(self::SESSION_USER_ID);
        Session::remove(self::SESSION_USER_ROLE);
        Session::remove(self::SESSION_USER_DATA);
        Session::destroy();
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool
    {
        Session::start();
        return Session::has(self::SESSION_USER_ID) && !empty(Session::get(self::SESSION_USER_ID));
    }

    /**
     * Get authenticated user ID
     */
    public static function id(): ?int
    {
        Session::start();
        $id = Session::get(self::SESSION_USER_ID);
        return $id ? (int)$id : null;
    }

    /**
     * Get authenticated user's role
     */
    public static function role(): ?string
    {
        Session::start();
        return Session::get(self::SESSION_USER_ROLE);
    }

    /**
     * Get authenticated user data array
     */
    public static function user(): ?array
    {
        Session::start();
        return Session::get(self::SESSION_USER_DATA);
    }

    /**
     * Refresh user data from database
     */
    public static function refresh(): ?array
    {
        $id = self::id();
        if (!$id) {
            return null;
        }

        try {
            $pdo = Database::pdo();
            $stmt = $pdo->prepare("
                SELECT u.user_id, u.role_id, r.role_name, u.full_name, u.email, u.grade_level, u.section, u.account_status, u.created_at
                FROM users u
                JOIN roles r ON u.role_id = r.role_id
                WHERE u.user_id = :id
            ");
            $stmt->execute(['id' => $id]);
            $user = $stmt->fetch();

            if ($user) {
                if ($user['account_status'] !== 'active') {
                    self::logout();
                    return null;
                }
                Session::set(self::SESSION_USER_ROLE, $user['role_name']);
                Session::set(self::SESSION_USER_DATA, $user);
                return $user;
            }
        } catch (\Exception $e) {
            // Fallback to existing session
        }

        return self::user();
    }

    /**
     * Check if user has specific role or one of given roles
     */
    public static function hasRole(string|array $roles): bool
    {
        if (!self::check()) {
            return false;
        }

        $currentRole = self::role();
        if (!$currentRole) {
            return false;
        }

        if (is_array($roles)) {
            return in_array($currentRole, $roles, true);
        }

        return $currentRole === $roles;
    }

    public static function isStudent(): bool
    {
        return self::hasRole('shs_student');
    }

    public static function isTeacher(): bool
    {
        return self::hasRole('ict_teacher');
    }

    public static function isAdmin(): bool
    {
        return self::hasRole('shs_admin');
    }

    /**
     * Enforce role check or redirect/abort
     */
    public static function enforceRole(string|array $roles): void
    {
        if (!self::check()) {
            Session::setFlash('error', 'Please sign in to access this page.');
            Response::redirect('login.php');
        }

        if (!self::hasRole($roles)) {
            Response::abort(403, 'Forbidden: You do not have permission to access this resource.');
        }
    }
}

