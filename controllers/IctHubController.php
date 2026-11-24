<?php
/**
 * ICT Literacy Learning Hub Controller
 * Enforces authentication, CSRF protection, rate limiting, and user-scoped data access.
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Middleware\AuthMiddleware;
use EnriKlassroom\Middleware\RateLimiter;
use EnriKlassroom\Services\IctHubCurriculum;
use EnriKlassroom\Services\IctHubService;
use Throwable;

class IctHubController
{
    /**
     * Load Learning Hub overview with live per-user metrics
     */
    public static function overview(): array
    {
        AuthMiddleware::handle();
        return IctHubService::getHubOverview(Auth::id());
    }

    /**
     * Load interactive module learning workspace for authenticated user
     */
    public static function moduleView(string $moduleKey): array
    {
        AuthMiddleware::handle();

        if (!IctHubCurriculum::isValidModuleKey($moduleKey)) {
            Response::abort(404, 'The requested ICT Literacy module does not exist.');
        }

        return IctHubService::getModuleWorkspace(Auth::id(), $moduleKey);
    }

    /**
     * Handle POST state mutations for diagnostics, lesson completion, hands-on activities, and assessments
     */
    public static function handleAction(): void
    {
        AuthMiddleware::handle();

        $isAjax = self::wantsJson();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            if ($isAjax) {
                Response::json(['success' => false, 'error' => 'Method not allowed.'], 405);
            }
            Response::redirect('ict-literacy-hub.php');
        }

        RateLimiter::enforce('ict_hub', 90, 600);

        if (!CSRF::validateRequest()) {
            if ($isAjax) {
                Response::json(['success' => false, 'error' => 'Invalid or expired security token. Please refresh the page.'], 403);
            }
            Session::setFlash('error', 'Security session expired. Please submit again.');
            Response::redirect('ict-literacy-hub.php');
        }

        $userId = Auth::id();
        $action = is_string($_POST['action'] ?? null) ? trim($_POST['action']) : '';
        $moduleKey = is_string($_POST['module_key'] ?? null) ? trim($_POST['module_key']) : '';

        if (!IctHubCurriculum::isValidModuleKey($moduleKey)) {
            if ($isAjax) {
                Response::json(['success' => false, 'error' => 'Invalid ICT module specified.'], 400);
            }
            Session::setFlash('error', 'Invalid ICT module specified.');
            Response::redirect('ict-literacy-hub.php');
        }

        try {
            switch ($action) {
                case 'start_module':
                    $metrics = IctHubService::startModule($userId, $moduleKey);
                    if ($isAjax) {
                        Response::json(['success' => true, 'metrics' => $metrics]);
                    }
                    Response::redirect("ict-module.php?module={$moduleKey}&tab=diagnostic");
                    break;

                case 'submit_diagnostic':
                    $answers = is_array($_POST['answers'] ?? null) ? $_POST['answers'] : [];
                    $result = IctHubService::submitDiagnostic($userId, $moduleKey, $answers);
                    if ($isAjax) {
                        Response::json(['success' => true, 'result' => $result]);
                    }
                    Session::setFlash(
                        'success',
                        "Diagnostic Check complete! Readiness baseline: {$result['familiarity_level']} ({$result['score']}/{$result['total_questions']}). You can now explore the structured lessons."
                    );
                    Response::redirect("ict-module.php?module={$moduleKey}&tab=diagnostic&diag_review=1");
                    break;

                case 'complete_lesson':
                    $lessonKey = is_string($_POST['lesson_key'] ?? null) ? trim($_POST['lesson_key']) : '';
                    $res = IctHubService::completeLesson($userId, $moduleKey, $lessonKey);
                    if ($isAjax) {
                        Response::json([
                            'success'     => true,
                            'metrics'     => $res['metrics'],
                            'next_lesson' => $res['next_lesson'],
                        ]);
                    }
                    if (!empty($res['next_lesson'])) {
                        Response::redirect("ict-module.php?module={$moduleKey}&tab=lessons&lesson={$res['next_lesson']}");
                    } else {
                        Session::setFlash('success', 'All 6 lesson sections reviewed! Continue with the hands-on activity below.');
                        Response::redirect("ict-module.php?module={$moduleKey}&tab=activity");
                    }
                    break;

                case 'submit_activity':
                    $res = IctHubService::submitActivity($userId, $moduleKey, $_POST);
                    if ($isAjax) {
                        Response::json(['success' => true, 'result' => $res]);
                    }
                    if ($res['is_completed']) {
                        Session::setFlash('success', "Hands-on activity completed ({$res['tasks_completed']}/{$res['total_tasks']} tasks verified)! You can now take the module assessment.");
                    } else {
                        Session::setFlash('warning', "Activity saved ({$res['tasks_completed']}/{$res['total_tasks']} tasks verified). Review the feedback below and complete any remaining tasks.");
                    }
                    Response::redirect("ict-module.php?module={$moduleKey}&tab=activity&act_review=1");
                    break;

                case 'submit_assessment':
                    $answers = is_array($_POST['answers'] ?? null) ? $_POST['answers'] : [];
                    $res = IctHubService::submitAssessment($userId, $moduleKey, $answers);
                    if ($isAjax) {
                        Response::json(['success' => true, 'result' => $res]);
                    }
                    if ($res['passed']) {
                        Session::setFlash('success', "Assessment passed! Score: {$res['score']}/{$res['total_questions']} ({$res['percentage']}%). Review the explanations below.");
                    } else {
                        Session::setFlash('warning', "Assessment graded: {$res['score']}/{$res['total_questions']} ({$res['percentage']}%). Review the feedback below and revisit the lesson sections before retaking.");
                    }
                    Response::redirect("ict-module.php?module={$moduleKey}&tab=assessment&review=latest");
                    break;

                default:
                    if ($isAjax) {
                        Response::json(['success' => false, 'error' => 'Unsupported action requested.'], 400);
                    }
                    Session::setFlash('error', 'Unsupported action requested.');
                    Response::redirect("ict-module.php?module={$moduleKey}");
                    break;
            }
        } catch (\InvalidArgumentException | \RuntimeException $e) {
            $isDevDebug = (env('APP_ENV', 'production') === 'development') && (env('APP_DEBUG', false) === true);
            $safeMsg = ($e instanceof \InvalidArgumentException || $isDevDebug)
                ? $e->getMessage()
                : 'Unable to complete your request. Please try again.';
            if ($isAjax) {
                Response::json(['success' => false, 'error' => $safeMsg], 422);
            }
            Session::setFlash('error', $safeMsg);
            Response::redirect("ict-module.php?module={$moduleKey}");
        } catch (Throwable $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] IctHub Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/security.log');
            $safeMsg = (env('APP_ENV', 'production') === 'development' && env('APP_DEBUG', false) === true)
                ? $e->getMessage()
                : 'An unexpected error occurred. Please try again.';
            if ($isAjax) {
                Response::json(['success' => false, 'error' => $safeMsg], 500);
            }
            Session::setFlash('error', $safeMsg);
            Response::redirect("ict-module.php?module={$moduleKey}");
        }
    }

    private static function wantsJson(): bool
    {
        $xrw = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        return strcasecmp($xrw, 'XMLHttpRequest') === 0 || stripos($accept, 'application/json') !== false;
    }
}
