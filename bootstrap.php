<?php
/**
 * EnriQclassroom — Centralized Bootstrap & PSR-4 Autoloader
 *
 * Include this file at the top of any entry point to automatically resolve
 * all EnriKlassroom\* namespace classes without manual require_once chains.
 *
 * Namespace-to-directory mapping (PSR-4):
 *   EnriKlassroom\Config\*      → config/
 *   EnriKlassroom\Core\*        → core/
 *   EnriKlassroom\Middleware\*  → middleware/
 *   EnriKlassroom\Models\*      → models/
 *   EnriKlassroom\Controllers\* → controllers/
 *   EnriKlassroom\Services\*    → services/
 */

declare(strict_types=1);

// Load environment variables first (needed by Database singleton)
require_once __DIR__ . '/config/environment.php';

spl_autoload_register(function (string $class): void {
    // Only handle our namespace
    $prefix = 'EnriKlassroom\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    // Map top-level namespace segments to directories
    $namespaceMap = [
        'Config\\'      => __DIR__ . '/config/',
        'Core\\'        => __DIR__ . '/core/',
        'Middleware\\'  => __DIR__ . '/middleware/',
        'Models\\'      => __DIR__ . '/models/',
        'Controllers\\' => __DIR__ . '/controllers/',
        'Services\\'    => __DIR__ . '/services/',
    ];

    // Strip the root namespace prefix
    $relative = substr($class, strlen($prefix));

    foreach ($namespaceMap as $nsSegment => $dir) {
        if (str_starts_with($relative, $nsSegment)) {
            $className = substr($relative, strlen($nsSegment));
            $file = $dir . str_replace('\\', DIRECTORY_SEPARATOR, $className) . '.php';

            if (file_exists($file)) {
                require_once $file;
            }
            return;
        }
    }
});
