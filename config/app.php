<?php
/**
 * EnriKlassroom Main Application Configuration
 */

declare(strict_types=1);

require_once __DIR__ . '/environment.php';

// Auto-detect base URL based on allowlisted incoming host or .env setting
if (!function_exists('detectBaseUrl')) {
    function detectBaseUrl(): string
    {
        $configured = rtrim((string)env('APP_URL', 'http://localhost/enriklassroom'), '/');
        $configuredHost = strtolower((string)(parse_url($configured, PHP_URL_HOST) ?: 'localhost'));
        $allowedHosts = [$configuredHost];
        if (env('APP_ENV', 'production') === 'development') {
            $allowedHosts = array_unique(array_merge($allowedHosts, ['localhost', '127.0.0.1', '[::1]']));
        }

        // Dynamically detect directory only if HTTP_HOST matches strict format and allowlist
        if (isset($_SERVER['HTTP_HOST'], $_SERVER['SCRIPT_NAME'])) {
            $rawHost = trim((string)$_SERVER['HTTP_HOST']);
            if (preg_match('/^(\[[0-9a-fA-F:]+\]|[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)*)(:\d{1,5})?$/', $rawHost)) {
                $hostOnly = str_starts_with($rawHost, '[')
                    ? strtolower(substr($rawHost, 0, (int)strpos($rawHost, ']') + 1))
                    : strtolower(explode(':', $rawHost)[0]);

                if (in_array($hostOnly, $allowedHosts, true)) {
                    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
                    $scheme = $isHttps ? 'https' : 'http';
                    $scriptDir = str_replace('\\', '/', dirname((string)$_SERVER['SCRIPT_NAME']));
                    $scriptDir = rtrim($scriptDir, '/');
                    return "{$scheme}://{$rawHost}{$scriptDir}";
                }
            }
        }

        return $configured !== '' ? $configured : 'http://localhost/enriklassroom';
    }
}

return [
    'name' => env('APP_NAME', 'EnriQclassroom'),
    'env' => env('APP_ENV', 'development'),
    'debug' => env('APP_DEBUG', true),
    'url' => detectBaseUrl(),
    'recommendation_threshold' => (int)env('RECOMMENDATION_THRESHOLD', 70),
    
    // Roles
    'roles' => [
        'student' => 'shs_student',
        'teacher' => 'ict_teacher',
        'admin'   => 'shs_admin',
    ],

    // File Uploads
    'uploads' => [
        'allowed_types' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            'application/zip'
        ],
        'allowed_extensions' => ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt', 'zip'],
        'max_file_size' => 15 * 1024 * 1024, // 15 MB
        'storage_path' => dirname(__DIR__) . '/storage/learning-sheets/',
    ],

    // Rate Limiting Rules (Attempts / Window in seconds)
    'rate_limits' => [
        'login'        => ['max_attempts' => 30, 'window' => 900], // 30 attempts per 15 mins for flexible development & testing
        'register'     => ['max_attempts' => 15, 'window' => 1800],
        'contact'      => ['max_attempts' => 15, 'window' => 600],
        'quiz_submit'  => ['max_attempts' => 30, 'window' => 600],
        'assistant'    => ['max_attempts' => 50, 'window' => 60],
    ],

    // Paths
    'paths' => [
        'base' => dirname(__DIR__),
        'storage' => dirname(__DIR__) . '/storage',
        'logs' => dirname(__DIR__) . '/storage/logs',
        'views' => dirname(__DIR__) . '/views',
    ]
];

