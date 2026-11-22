<?php
/**
 * EnriKlassroom Secure Session Manager
 */

declare(strict_types=1);

namespace EnriKlassroom\Core;

class Session
{
    private const SESSION_LIFETIME = 7200; // 2 hours

    /**
     * Start secure session
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            self::checkTimeout();
            return;
        }

        // Configure session cookie parameters
        $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
            || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

        session_set_cookie_params([
            'lifetime' => self::SESSION_LIFETIME,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_start();
        self::checkTimeout();
    }

    /**
     * Check and update session timeout
     */
    private static function checkTimeout(): void
    {
        $now = time();
        if (isset($_SESSION['_last_activity'])) {
            if ($now - $_SESSION['_last_activity'] > self::SESSION_LIFETIME) {
                self::destroy();
                session_start();
                self::setFlash('info', 'Your session has expired due to inactivity. Please log in again.');
                return;
            }
        }
        $_SESSION['_last_activity'] = $now;
    }

    /**
     * Regenerate session ID safely
     */
    public static function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    /**
     * Set a session variable
     */
    public static function set(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Get a session variable
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if key exists
     */
    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Remove key
     */
    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    /**
     * Set flash message
     */
    public static function setFlash(string $type, string $message): void
    {
        self::start();
        $_SESSION['_flash'][$type][] = $message;
    }

    /**
     * Check if flash messages exist
     */
    public static function hasFlash(string $type = ''): bool
    {
        self::start();
        if (empty($type)) {
            return !empty($_SESSION['_flash']);
        }
        return !empty($_SESSION['_flash'][$type]);
    }

    /**
     * Get and clear flash messages for a type
     */
    public static function getFlash(string $type): array
    {
        self::start();
        $messages = $_SESSION['_flash'][$type] ?? [];
        unset($_SESSION['_flash'][$type]);
        return $messages;
    }

    /**
     * Get and clear all flash messages
     */
    public static function getAllFlashes(): array
    {
        self::start();
        $flashes = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $flashes;
    }

    /**
     * Completely destroy session and clear session cookie
     */
    public static function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }
            session_destroy();
        }
    }
}

