<?php
/**
 * Learning Sheet Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class LearningSheet
{
    public static function allPublished(?int $categoryId = null, ?string $search = null): array
    {
        $pdo = Database::pdo();
        $sql = "
            SELECT s.*, c.category_name, u.full_name AS uploader_name
            FROM learning_sheets s
            JOIN learning_categories c ON s.category_id = c.category_id
            LEFT JOIN users u ON s.uploaded_by_user_id = u.user_id
            WHERE s.publication_status = 'published'
        ";
        $params = [];

        if ($categoryId) {
            $sql .= " AND s.category_id = :cat_id";
            $params['cat_id'] = $categoryId;
        }

        if ($search && trim($search) !== '') {
            $sql .= " AND (s.title LIKE :search OR s.description LIKE :search OR s.original_filename LIKE :search)";
            $params['search'] = '%' . trim($search) . '%';
        }

        $sql .= " ORDER BY s.uploaded_at DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function allForManagement(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("
            SELECT s.*, c.category_name, u.full_name AS uploader_name
            FROM learning_sheets s
            JOIN learning_categories c ON s.category_id = c.category_id
            LEFT JOIN users u ON s.uploaded_by_user_id = u.user_id
            ORDER BY s.uploaded_at DESC
        ");
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT s.*, c.category_name, u.full_name AS uploader_name
            FROM learning_sheets s
            JOIN learning_categories c ON s.category_id = c.category_id
            LEFT JOIN users u ON s.uploaded_by_user_id = u.user_id
            WHERE s.sheet_id = :id
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO learning_sheets (uploaded_by_user_id, category_id, title, description, file_path, original_filename, mime_type, file_size, publication_status, uploaded_at)
            VALUES (:user_id, :cat_id, :title, :description, :file_path, :original_filename, :mime_type, :file_size, :status, NOW())
        ");

        $stmt->execute([
            'user_id'           => $data['uploaded_by_user_id'] ? (int)$data['uploaded_by_user_id'] : null,
            'cat_id'            => (int)$data['category_id'],
            'title'             => trim($data['title']),
            'description'       => trim($data['description']),
            'file_path'         => $data['file_path'],
            'original_filename' => $data['original_filename'],
            'mime_type'         => $data['mime_type'],
            'file_size'         => (int)$data['file_size'],
            'status'            => $data['publication_status'] ?? 'published'
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::pdo();
        $sheet = self::findById($id);
        if ($sheet) {
            // Remove physical file
            $config = require dirname(__DIR__) . '/config/app.php';
            $filePath = $config['uploads']['storage_path'] . $sheet['file_path'];
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $stmt = $pdo->prepare("DELETE FROM learning_sheets WHERE sheet_id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function countAll(): int
    {
        $pdo = Database::pdo();
        return (int)$pdo->query("SELECT COUNT(*) FROM learning_sheets WHERE publication_status = 'published'")->fetchColumn();
    }
}

