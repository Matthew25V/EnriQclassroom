<?php
/**
 * EnriKlassroom Main Application Configuration
 */

declare(strict_types=1);

require_once __DIR__ . '/environment.php';

// Auto-detect base URL based on incoming server request or .env setting
if (!function_exists('detectBaseUrl')) {
    function detectBaseUrl(): string
    {
        // If in a live web request, dynamically detect directory so /enriklassroom and /EnriQlassroom both work seamlessly
        if (isset($_SERVER['HTTP_HOST']) && isset($_SERVER['SCRIPT_NAME'])) {
            $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'];
            $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
            $scriptDir = rtrim($scriptDir, '/');
            return "{$scheme}://{$host}{$scriptDir}";
        }

        $configured = env('APP_URL');
        if (!empty($configured)) {
            return rtrim((string)$configured, '/');
        }

        return 'http://localhost/enriklassroom';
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
        'login'        => ['max_attempts' => 5,  'window' => 900], // 5 attempts per 15 mins
        'register'     => ['max_attempts' => 5,  'window' => 1800], // 5 attempts per 30 mins
        'contact'      => ['max_attempts' => 5,  'window' => 600], // 5 inquiries per 10 mins
        'quiz_submit'  => ['max_attempts' => 20, 'window' => 600], // 20 per 10 mins
        'assistant'    => ['max_attempts' => 30, 'window' => 60],  // 30 per min
    ],

    // Paths
    'paths' => [
        'base' => dirname(__DIR__),
        'storage' => dirname(__DIR__) . '/storage',
        'logs' => dirname(__DIR__) . '/storage/logs',
        'views' => dirname(__DIR__) . '/views',
    ]
];

