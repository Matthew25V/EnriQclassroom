<?php
/**
 * EnriKlassroom Environment Loader
 * Safely parses .env file without external dependencies
 * Windows & XAMPP compatible (avoids PHP Windows is_readable dotfile bug)
 */

declare(strict_types=1);

if (!function_exists('loadEnv')) {
    function loadEnv(string $envFilePath): void
    {
        if (!file_exists($envFilePath)) {
            return;
        }

        $content = @file_get_contents($envFilePath);
        if ($content === false) {
            return;
        }

        $lines = preg_split('/\r\n|\r|\n/', $content);
        if (!$lines) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);

            // Skip comments and empty lines
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            // Split by the first '=' character
            $parts = explode('=', $line, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $key = trim($parts[0]);
            $value = trim($parts[1]);

            // Strip enclosing quotes if present
            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }

            // Populate $_ENV, $_SERVER, and putenv
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}

// Auto-load root .env
$rootEnv = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
loadEnv($rootEnv);

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, $_ENV)) {
            $val = $_ENV[$key];
        } elseif (array_key_exists($key, $_SERVER)) {
            $val = $_SERVER[$key];
        } else {
            $val = getenv($key);
            if ($val === false) {
                return $default;
            }
        }

        // Normalize boolean strings
        $lower = strtolower((string)$val);
        if ($lower === 'true' || $lower === '(true)') {
            return true;
        }
        if ($lower === 'false' || $lower === '(false)') {
            return false;
        }
        if ($lower === 'null' || $lower === '(null)') {
            return null;
        }

        return $val;
    }
}

if (PHP_SAPI !== 'cli') {
    $isDevDebug = (env('APP_ENV', 'production') === 'development') && (env('APP_DEBUG', false) === true);
    if (!$isDevDebug) {
        ini_set('display_errors', '0');
        ini_set('display_startup_errors', '0');
        ini_set('log_errors', '1');
        $logDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs';
        if (is_dir($logDir)) {
            ini_set('error_log', $logDir . DIRECTORY_SEPARATOR . 'php-error.log');
        }
    }
}
