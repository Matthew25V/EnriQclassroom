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
     * Render hidden HTML input field
     */
    public static function field(): string
    {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Validate an incoming CSRF token
     */
    public static function validate(?string $token): bool
    {
        Session::start();
        $stored = Session::get(self::TOKEN_KEY);

        if (!$stored || !is_string($stored) || !$token || !is_string($token)) {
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
        return self::validate($token);
    }
}

