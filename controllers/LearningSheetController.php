<?php
/**
 * Learning Sheets Controller
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Validator;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\LearningSheet;
use EnriKlassroom\Models\LearningCategory;
use EnriKlassroom\Models\AuditLog;
use EnriKlassroom\Services\FileUploadService;
use EnriKlassroom\Middleware\RoleMiddleware;
use EnriKlassroom\Middleware\AuthMiddleware;
use Exception;

class LearningSheetController
{
    /**
     * Display Digital Learning Sheets
     */
    public static function index(): array
    {
        $categoryId = isset($_GET['category']) && is_scalar($_GET['category']) ? (int)$_GET['category'] : null;
        $search = isset($_GET['search']) && is_string($_GET['search']) ? trim($_GET['search']) : null;

        $categories = LearningCategory::all();
        $sheets = LearningSheet::allPublished($categoryId, $search);

        return [
            'categories'        => $categories,
            'sheets'            => $sheets,
            'selected_category' => $categoryId,
            'search_term'       => $search
        ];
    }

    /**
     * Handle File Upload (Teacher or Administrator only)
     */
    public static function upload(): void
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('learning-sheets.php');
        }

        if (!CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token invalid.');
            Response::redirect('learning-sheets.php');
        }

        $validator = Validator::make($_POST)
            ->required('title')
            ->required('category_id')
            ->integer('category_id', 'Category')
            ->required('description');

        if ($validator->fails() || !isset($_FILES['sheet_file'])) {
            Session::setFlash('error', 'Please fill in all sheet details and select a valid file.');
            Response::redirect('learning-sheets.php');
        }

        $categoryId = (int)$_POST['category_id'];
        if (LearningCategory::findById($categoryId) === null) {
            Session::setFlash('error', 'Selected curriculum category does not exist.');
            Response::redirect('learning-sheets.php');
        }

        $uploadedFileName = null;
        try {
            // Upload through secure service
            $uploadData = FileUploadService::uploadSheet($_FILES['sheet_file']);
            $uploadedFileName = $uploadData['file_path'];

            $sheetId = LearningSheet::create([
                'uploaded_by_user_id' => Auth::id(),
                'category_id'         => $categoryId,
                'title'               => trim($_POST['title']),
                'description'         => trim($_POST['description']),
                'file_path'           => $uploadData['file_path'],
                'original_filename'   => $uploadData['original_filename'],
                'mime_type'           => $uploadData['mime_type'],
                'file_size'           => $uploadData['file_size'],
                'publication_status'  => 'published'
            ]);

            AuditLog::record(Auth::id(), 'SHEET_UPLOADED', 'SHEET', $sheetId, "Uploaded sheet: {$_POST['title']}");

            Session::setFlash('success', 'Digital Learning Sheet successfully uploaded and published!');
            Response::redirect('learning-sheets.php');

        } catch (\RuntimeException $e) {
            self::cleanupOrphanUpload($uploadedFileName);
            Session::setFlash('error', 'Upload failed: ' . $e->getMessage());
            Response::redirect('learning-sheets.php');
        } catch (\Throwable $e) {
            self::cleanupOrphanUpload($uploadedFileName);
            error_log("[" . date('Y-m-d H:i:s') . "] Sheet Upload Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/security.log');
            $msg = (env('APP_ENV', 'production') === 'development' && env('APP_DEBUG', false) === true)
                ? 'Upload failed: ' . $e->getMessage()
                : 'Upload could not be completed. Please try again.';
            Session::setFlash('error', $msg);
            Response::redirect('learning-sheets.php');
        }
    }

    private static function cleanupOrphanUpload(?string $fileName): void
    {
        if ($fileName === null || $fileName === '') {
            return;
        }
        $config = require dirname(__DIR__) . '/config/app.php';
        $storageDir = realpath($config['uploads']['storage_path']);
        $safeName = basename($fileName);
        $fullPath = ($storageDir !== false) ? realpath($storageDir . DIRECTORY_SEPARATOR . $safeName) : false;
        if ($storageDir !== false && $fullPath !== false && str_starts_with($fullPath, $storageDir . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * Protected File Download
     * Requires valid authenticated session
     */
    public static function download(int $sheetId): void
    {
        AuthMiddleware::handle();

        $sheet = LearningSheet::findById($sheetId);
        if (!$sheet || $sheet['publication_status'] !== 'published') {
            Response::abort(404, 'The requested learning sheet does not exist or is not published.');
        }

        $config = require dirname(__DIR__) . '/config/app.php';
        $storageDir = realpath($config['uploads']['storage_path']);
        $safeFileName = basename((string)$sheet['file_path']);
        $fullPath = ($storageDir !== false) ? realpath($storageDir . DIRECTORY_SEPARATOR . $safeFileName) : false;

        if (
            $storageDir === false
            || $fullPath === false
            || !str_starts_with($fullPath, $storageDir . DIRECTORY_SEPARATOR)
            || !is_file($fullPath)
            || !is_readable($fullPath)
        ) {
            Response::abort(404, 'The underlying storage file could not be located on the server.');
        }

        AuditLog::record(Auth::id(), 'SHEET_DOWNLOADED', 'SHEET', $sheetId, "Downloaded sheet: {$sheet['title']}");

        $downloadName = str_replace(["\r", "\n", '"', '\\'], '', (string)$sheet['original_filename']);
        if ($downloadName === '') {
            $downloadName = $safeFileName;
        }

        // Send headers for protected download
        header('X-Content-Type-Options: nosniff');
        header('Content-Description: File Transfer');
        header('Content-Type: ' . $sheet['mime_type']);
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Content-Length: ' . filesize($fullPath));

        // Clear output buffers
        while (ob_get_level()) {
            ob_end_clean();
        }

        readfile($fullPath);
        exit;
    }

    /**
     * Delete Learning Sheet
     */
    public static function delete(int $id): void
    {
        RoleMiddleware::handle(['ict_teacher', 'shs_admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token expired or invalid.');
            Response::redirect('learning-sheets.php');
        }

        LearningSheet::delete($id);
        AuditLog::record(Auth::id(), 'SHEET_DELETED', 'SHEET', $id, "Deleted sheet ID: {$id}");

        Session::setFlash('success', 'Learning sheet removed successfully.');
        Response::redirect('learning-sheets.php');
    }
}

