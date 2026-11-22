<?php
/**
 * Authentication Middleware
 */

declare(strict_types=1);

namespace EnriKlassroom\Middleware;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\Response;

class AuthMiddleware
{
    /**
     * Handle incoming request: require active user session
     */
    public static function handle(): void
    {
        if (!Auth::check()) {
            Session::setFlash('error', 'Please log in to continue.');
            Response::redirect('login.php');
        }

        // Verify account is active
        $user = Auth::refresh();
        if (!$user || $user['account_status'] !== 'active') {
            Auth::logout();
            Session::setFlash('error', 'Your account is deactivated or suspended. Please contact the administrator.');
            Response::redirect('login.php');
        }
    }
}

