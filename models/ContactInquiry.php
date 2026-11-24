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
}

