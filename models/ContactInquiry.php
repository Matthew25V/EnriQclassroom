<?php
/**
 * Contact Inquiry Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class ContactInquiry
{
    public static function create(array $data): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO contact_inquiries (name, email, subject, message, status, submitted_at)
            VALUES (:name, :email, :subject, :message, 'new', NOW())
        ");

        $stmt->execute([
            'name'    => trim($data['name']),
            'email'   => strtolower(trim($data['email'])),
            'subject' => trim($data['subject']),
            'message' => trim($data['message'])
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function all(int $limit = 50): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("SELECT * FROM contact_inquiries ORDER BY submitted_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("UPDATE contact_inquiries SET status = :status WHERE inquiry_id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }
}

