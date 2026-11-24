<?php
/**
 * Cross-Site Request Forgery (CSRF) Protection
 */

declare(strict_types=1);

namespace EnriKlassroom\Core;

class CSRF
{
    private const TOKEN_KEY = '_csrf_token';

    /**
     * Get or generate the current session CSRF token
     */
    public static function token(): string
    {
        Session::start();
        $token = Session::get(self::TOKEN_KEY);
        if (!$token || !is_string($token)) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::TOKEN_KEY, $token);
        }
        return $token;
    }

    /**
     * Force-rotate the session CSRF token (e.g. on authentication state change)
     */
    public static function rotate(): string
    {
        Session::start();
        $token = bin2hex(random_bytes(32));
        Session::set(self::TOKEN_KEY, $token);
        return $token;
    }

    /**
     * Render hidden HTML input field
     */
    public static function field(): string
    {
        $token = htmlspecialchars(self::token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Validate an incoming CSRF token
     */
    public static function validate(mixed $token): bool
    {
        Session::start();
        $stored = Session::get(self::TOKEN_KEY);

        if (!is_string($stored) || $stored === '' || !is_string($token) || $token === '') {
            return false;
        }

        return hash_equals($stored, $token);
    }

    /**
     * Validate from request ($_POST or HTTP header)
     */
    public static function validateRequest(): bool
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        return is_string($token) && self::validate($token);
    }
}

