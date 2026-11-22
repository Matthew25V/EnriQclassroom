<?php
/**
 * Role-Based Authorization Middleware
 */

declare(strict_types=1);

namespace EnriKlassroom\Middleware;

// Ensure AuthMiddleware is loaded — RoleMiddleware::handle() delegates to it
require_once __DIR__ . '/AuthMiddleware.php';

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\AuditLog;

class RoleMiddleware
{
    /**
     * Handle incoming request: require specific role or roles
     */
    public static function handle(string|array $roles): void
    {
        AuthMiddleware::handle();

        if (!Auth::hasRole($roles)) {
            $required = is_array($roles) ? implode(', ', $roles) : $roles;
            AuditLog::record(
                Auth::id(),
                'UNAUTHORIZED_ACCESS_ATTEMPT',
                'ROLE',
                null,
                "User with role '" . Auth::role() . "' attempted to access route restricted to: {$required}"
            );

            Response::abort(403, 'Access Denied: You do not possess the required permissions to access this page.');
        }
    }
}

