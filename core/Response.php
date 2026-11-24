<?php
/**
 * HTTP Response and URL Generation Helper
 */

declare(strict_types=1);

namespace EnriKlassroom\Core;

class Response
{
    private static ?array $config = null;

    private static function getConfig(): array
    {
        if (self::$config === null) {
            self::$config = require dirname(__DIR__) . '/config/app.php';
        }
        return self::$config;
    }

    /**
     * Generate application URL
     */
    public static function url(string $path = ''): string
    {
        $config = self::getConfig();
        $baseUrl = rtrim($config['url'], '/');
        $path = ltrim($path, '/');

        return $path === '' ? $baseUrl . '/' : "{$baseUrl}/{$path}";
    }

    /**
     * Generate URL for assets
     */
    public static function asset(string $path): string
    {
        return self::url('public/assets/' . ltrim($path, '/'));
    }

    /**
     * Perform HTTP redirect (restricted to internal application URLs)
     */
    public static function redirect(string $path, int $status = 302): never
    {
        $path = str_replace(["\r", "\n"], '', $path);
        $baseUrl = rtrim(self::url(''), '/');

        // If path is not full http:// or https://, prepend base URL
        if (!str_starts_with($path, 'http://') && !str_starts_with($path, 'https://')) {
            $path = self::url($path);
        } elseif (!str_starts_with($path, $baseUrl . '/') && $path !== $baseUrl) {
            $path = self::url('');
        }

        http_response_code($status);
        header("Location: {$path}");
        exit;
    }

    /**
     * Send JSON response and exit
     */
    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Abort execution with HTTP status code and view
     */
    public static function abort(int $statusCode, string $message = ''): never
    {
        http_response_code($statusCode);

        $viewPath = dirname(__DIR__) . "/views/errors/{$statusCode}.php";
        if (file_exists($viewPath)) {
            $errorMessage = $message;
            require $viewPath;
            exit;
        }

        // Fallback default error page
        $safeMsg = htmlspecialchars($message ?: "Error {$statusCode}", ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo "<!DOCTYPE html><html><head><title>Error {$statusCode}</title><style>body{font-family:sans-serif;background:#0A192F;color:#fff;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;text-align:center;}h1{font-size:3rem;margin:0;color:#0EA5E9;}p{color:#94A3B8;}a{color:#38BDF8;}</style></head><body><div><h1>{$statusCode}</h1><p>{$safeMsg}</p><br><a href='" . self::url('') . "'>Return Home</a></div></body></html>";
        exit;
    }

    /**
     * Safe HTML escaping shorthand
     */
    public static function e(?string $text): string
    {
        return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Parse lightweight educational Markdown into safe, formatted HTML
     */
    public static function markdown(?string $markdown): string
    {
        if ($markdown === null || trim($markdown) === '') {
            return '';
        }

        // 1. Strictly escape all raw HTML characters first
        $text = htmlspecialchars($markdown, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $text = str_replace(["\r\n", "\r"], "\n", $text);

        // 2. Tokenize fenced code blocks before running any inline/block rules
        $codeBlockTokens = [];
        $text = preg_replace_callback('/```([a-zA-Z0-9_-]*)\n([\s\S]*?)```/', function ($matches) use (&$codeBlockTokens) {
            $lang = trim($matches[1]);
            $code = trim($matches[2]);
            $class = $lang !== '' ? ' class="language-' . $lang . '"' : '';
            $token = "\x00CODEBLOCK_" . count($codeBlockTokens) . "\x00";
            $codeBlockTokens[$token] = '<pre><code' . $class . '>' . $code . '</code></pre>';
            return "\n\n{$token}\n\n";
        }, $text);

        // 3. Tokenize inline code spans before emphasis/links
        $inlineCodeTokens = [];
        $text = preg_replace_callback('/`([^`\n]+)`/', function ($matches) use (&$inlineCodeTokens) {
            $token = "\x00INLINECODE_" . count($inlineCodeTokens) . "\x00";
            $inlineCodeTokens[$token] = '<code>' . $matches[1] . '</code>';
            return $token;
        }, $text);

        // 4. Parse Markdown links BEFORE emphasis so underscores in URLs are never mangled
        $linkTokens = [];
        $text = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) use (&$linkTokens) {
            $label = $m[1];
            $label = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $label);
            $label = preg_replace('/__([^_]+)__/', '<strong>$1</strong>', $label);
            $label = preg_replace('/(?<!\*)\*([^*]+)\*(?!\*)/', '<em>$1</em>', $label);
            $label = preg_replace('/(?<!_)_([^_]+)_(?!_)/', '<em>$1</em>', $label);

            $url = trim($m[2]);
            $hasUnsafeScheme = str_starts_with($url, '//')
                || preg_match('/(?:javascript|vbscript|data|file):/i', $url) === 1
                || str_contains($url, '&quot;')
                || str_contains($url, '&#039;')
                || str_contains($url, '&lt;')
                || str_contains($url, '&gt;');
            $isAllowedUrl = preg_match('/^(?:https?:\/\/[a-zA-Z0-9\-._~:\/?#\[\]@!$&()*+,;=%]+|\/[a-zA-Z0-9_\-\.\/?=&%#]*|[a-zA-Z0-9_\-\.]+(?:\/[a-zA-Z0-9_\-\.\/?=&%#]*)?)$/', $url) === 1;

            if (!$hasUnsafeScheme && $isAllowedUrl) {
                $isExternal = str_starts_with($url, 'http://') || str_starts_with($url, 'https://');
                $rel = $isExternal ? ' target="_blank" rel="noopener noreferrer"' : '';
                $token = "\x00LINK_" . count($linkTokens) . "\x00";
                $linkTokens[$token] = '<a href="' . $url . '"' . $rel . ' class="lesson-link">' . $label . '</a>';
                return $token;
            }
            return $label;
        }, $text);

        // 5. Headings
        $text = preg_replace('/^###[ \t]+([^\n]+)$/m', "\n\n<h3 class=\"lesson-subheading\">$1</h3>\n\n", $text);
        $text = preg_replace('/^##[ \t]+([^\n]+)$/m', "\n\n<h2 class=\"lesson-heading\">$1</h2>\n\n", $text);
        $text = preg_replace('/^#[ \t]+([^\n]+)$/m', "\n\n<h1 class=\"lesson-main-heading\">$1</h1>\n\n", $text);

        // 6. Bold & Italic
        $text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text);
        $text = preg_replace('/__([^_]+)__/', '<strong>$1</strong>', $text);
        $text = preg_replace('/(?<!\*)\*([^*]+)\*(?!\*)/', '<em>$1</em>', $text);
        $text = preg_replace('/(?<!_)_([^_]+)_(?!_)/', '<em>$1</em>', $text);

        // 7. Blockquotes: > quote (handles escaped &gt;)
        $text = preg_replace('/^(?:&gt;|>)[ \t]+([^\n]+)$/m', "\n\n<blockquote class=\"lesson-quote\">$1</blockquote>\n\n", $text);

        // 8. Horizontal rule: --- or ***
        $text = preg_replace('/^[-*_]{3,}$/m', "\n\n<hr class=\"lesson-divider\">\n\n", $text);

        // 9. Unordered Lists
        $text = preg_replace_callback('/((?:^[ \t]*[-*][ \t]+[^\n]+(?:\n|$))+)/m', function ($matches) {
            $items = preg_split('/\n/', trim($matches[1]));
            $html = '<ul class="lesson-list">';
            foreach ($items as $item) {
                $cleaned = preg_replace('/^[ \t]*[-*][ \t]+/', '', $item);
                if (trim($cleaned) !== '') {
                    $html .= '<li>' . trim($cleaned) . '</li>';
                }
            }
            $html .= '</ul>';
            return "\n\n" . $html . "\n\n";
        }, $text);

        // 10. Ordered Lists
        $text = preg_replace_callback('/((?:^[ \t]*\d+\.[ \t]+[^\n]+(?:\n|$))+)/m', function ($matches) {
            $items = preg_split('/\n/', trim($matches[1]));
            $html = '<ol class="lesson-ordered-list">';
            foreach ($items as $item) {
                $cleaned = preg_replace('/^[ \t]*\d+\.[ \t]+/', '', $item);
                if (trim($cleaned) !== '') {
                    $html .= '<li>' . trim($cleaned) . '</li>';
                }
            }
            $html .= '</ol>';
            return "\n\n" . $html . "\n\n";
        }, $text);

        // Restore inline tokens before paragraph assembly
        if (!empty($linkTokens)) {
            $text = strtr($text, $linkTokens);
        }
        if (!empty($inlineCodeTokens)) {
            $text = strtr($text, $inlineCodeTokens);
        }

        // 11. Split by blank lines into paragraphs, avoiding wrapping existing block tags or code block tokens
        $blocks = preg_split('/\n{2,}/', $text);
        $result = [];

        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }

            if (preg_match('/^<(?:h[1-6]|ul|ol|pre|blockquote|hr|table|div)/i', $block) || str_starts_with($block, "\x00CODEBLOCK_")) {
                $result[] = $block;
            } else {
                $result[] = '<p>' . nl2br($block) . '</p>';
            }
        }

        $rendered = implode("\n\n", $result);
        if (!empty($codeBlockTokens)) {
            $rendered = strtr($rendered, $codeBlockTokens);
        }

        return $rendered;
    }
}

// Global helper functions
if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return Response::url($path);
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return Response::asset($path);
    }
}

if (!function_exists('e')) {
    function e(?string $text): string
    {
        return Response::e($text);
    }
}

if (!function_exists('markdown')) {
    function markdown(?string $text): string
    {
        return Response::markdown($text);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path, int $status = 302): never
    {
        Response::redirect($path, $status);
    }
}

