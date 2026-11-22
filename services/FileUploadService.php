<?php
/**
 * Secure File Upload Service
 * Enforces strict MIME, extension, size, and path traversal protections
 */

declare(strict_types=1);

namespace EnriKlassroom\Services;

use RuntimeException;
use finfo;

class FileUploadService
{
    /**
     * Process and validate an uploaded learning sheet file
     *
     * @param array $file $_FILES['sheet_file']
     * @return array [ 'file_path' => string, 'original_filename' => string, 'mime_type' => string, 'file_size' => int ]
     */
    public static function uploadSheet(array $file): array
    {
        $config = require dirname(__DIR__) . '/config/app.php';
        $uploadRules = $config['uploads'];

        // 1. Check for standard PHP upload errors
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new RuntimeException("Invalid upload parameters.");
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new RuntimeException("Exceeded maximum file size limit (15MB).");
            case UPLOAD_ERR_PARTIAL:
                throw new RuntimeException("File upload was only partially completed. Please try again.");
            case UPLOAD_ERR_NO_FILE:
                throw new RuntimeException("No file was uploaded.");
            default:
                throw new RuntimeException("An unknown error occurred during file upload.");
        }

        // 2. Validate File Size
        if ($file['size'] > $uploadRules['max_file_size']) {
            throw new RuntimeException("File size exceeds permitted maximum of 15MB.");
        }

        // 3. Prevent Path Traversal on original filename
        $originalName = basename($file['name']);
        // Strip non-printable / dangerous characters
        $originalName = preg_replace('/[^a-zA-Z0-9_\-\. ]/', '', $originalName);
        if ($originalName === '') {
            $originalName = 'learning_sheet.pdf';
        }

        // 4. Validate Extension
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, $uploadRules['allowed_extensions'], true)) {
            throw new RuntimeException("Invalid file extension '.{$ext}'. Allowed formats: " . implode(', ', $uploadRules['allowed_extensions']));
        }

        // Explicitly reject executable / script extensions
        $dangerous = ['php', 'phtml', 'php3', 'php4', 'php5', 'phps', 'cgi', 'pl', 'exe', 'sh', 'bat', 'cmd', 'js', 'html', 'htm', 'vbs'];
        if (in_array($ext, $dangerous, true)) {
            throw new RuntimeException("Upload rejected: Executable or script files are strictly prohibited.");
        }

        // 5. Validate MIME type using PHP fileinfo (server-side inspection, not client header)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($file['tmp_name']);

        if (!$detectedMime || !in_array($detectedMime, $uploadRules['allowed_types'], true)) {
            throw new RuntimeException("Security check failed: File type '{$detectedMime}' is not permitted.");
        }

        // 6. Generate Randomized Filename to prevent overwriting and traversal
        $randomName = bin2hex(random_bytes(16)) . '.' . $ext;
        $destinationDir = rtrim($uploadRules['storage_path'], '/\\') . DIRECTORY_SEPARATOR;

        if (!is_dir($destinationDir)) {
            mkdir($destinationDir, 0755, true);
        }

        $destinationPath = $destinationDir . $randomName;

        // 7. Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $destinationPath)) {
            throw new RuntimeException("Failed to save uploaded file into secure storage.");
        }

        return [
            'file_path'         => $randomName,
            'original_filename' => $originalName,
            'mime_type'         => $detectedMime,
            'file_size'         => (int)$file['size']
        ];
    }
}

