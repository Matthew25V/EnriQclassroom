<?php
/**
 * User Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class User
{
    public static function findById(int $userId): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT u.*, r.role_name, r.description AS role_description
            FROM users u
            JOIN roles r ON u.role_id = r.role_id
            WHERE u.user_id = :id
        ");
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT u.*, r.role_name, r.description AS role_description
            FROM users u
            JOIN roles r ON u.role_id = r.role_id
            WHERE u.email = :email
        ");
        $stmt->execute(['email' => strtolower(trim($email))]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Create a new student (Strictly role_id = 1 / 'shs_student')
     */
    public static function createStudent(array $data): int
    {
        $pdo = Database::pdo();

        // Get student role id
        $roleStmt = $pdo->prepare("SELECT role_id FROM roles WHERE role_name = 'shs_student' LIMIT 1");
        $roleStmt->execute();
        $roleId = (int)$roleStmt->fetchColumn();

        $stmt = $pdo->prepare("
            INSERT INTO users (role_id, full_name, email, password_hash, grade_level, section, account_status, created_at, updated_at)
            VALUES (:role_id, :full_name, :email, :password_hash, :grade_level, :section, 'active', NOW(), NOW())
        ");

        $stmt->execute([
            'role_id'       => $roleId,
            'full_name'     => trim($data['full_name']),
            'email'         => strtolower(trim($data['email'])),
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            'grade_level'   => trim($data['grade_level'] ?? 'Grade 11'),
            'section'       => trim($data['section'] ?? '')
        ]);

        $newId = (int)$pdo->lastInsertId();

        AuditLog::record($newId, 'USER_REGISTERED', 'USER', $newId, "Student registered: {$data['email']}");

        return $newId;
    }

    /**
     * Create teacher or admin user (Administrative or setup process only)
     */
    public static function createStaff(array $data, string $roleName): int
    {
        $pdo = Database::pdo();

        $roleStmt = $pdo->prepare("SELECT role_id FROM roles WHERE role_name = :role LIMIT 1");
        $roleStmt->execute(['role' => $roleName]);
        $roleId = (int)$roleStmt->fetchColumn();

        if (!$roleId) {
            throw new \InvalidArgumentException("Invalid role specified: {$roleName}");
        }

        $stmt = $pdo->prepare("
            INSERT INTO users (role_id, full_name, email, password_hash, grade_level, section, account_status, created_at, updated_at)
            VALUES (:role_id, :full_name, :email, :password_hash, :grade_level, :section, 'active', NOW(), NOW())
        ");

        $stmt->execute([
            'role_id'       => $roleId,
            'full_name'     => trim($data['full_name']),
            'email'         => strtolower(trim($data['email'])),
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            'grade_level'   => trim($data['grade_level'] ?? 'Faculty'),
            'section'       => trim($data['section'] ?? 'ICT')
        ]);

        $newId = (int)$pdo->lastInsertId();
        AuditLog::record($newId, 'STAFF_PROVISIONED', 'USER', $newId, "Account created with role {$roleName}: {$data['email']}");

        return $newId;
    }

    public static function updateStatus(int $userId, string $status): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("UPDATE users SET account_status = :status, updated_at = NOW() WHERE user_id = :id");
        return $stmt->execute(['status' => $status, 'id' => $userId]);
    }

    public static function updateRole(int $userId, int $roleId): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("UPDATE users SET role_id = :role_id, updated_at = NOW() WHERE user_id = :id");
        return $stmt->execute(['role_id' => $roleId, 'id' => $userId]);
    }

    public static function allUsers(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT u.user_id, u.full_name, u.email, u.grade_level, u.section, u.account_status, u.created_at, u.last_login_at, r.role_id, r.role_name
            FROM users u
            JOIN roles r ON u.role_id = r.role_id
            ORDER BY u.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function countByRole(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT r.role_name, COUNT(u.user_id) AS total
            FROM roles r
            LEFT JOIN users u ON r.role_id = u.role_id
            GROUP BY r.role_name
        ");
        $stmt->execute();
        $results = $stmt->fetchAll();

        $counts = [
            'shs_student' => 0,
            'ict_teacher' => 0,
            'shs_admin'   => 0,
            'total'       => 0
        ];

        foreach ($results as $row) {
            $counts[$row['role_name']] = (int)$row['total'];
            $counts['total'] += (int)$row['total'];
        }

        return $counts;
    }

    public static function hasAnyAdmin(): bool
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM users u
            JOIN roles r ON u.role_id = r.role_id
            WHERE r.role_name = 'shs_admin'
        ");
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function countActiveAdmins(): int
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM users u
            JOIN roles r ON u.role_id = r.role_id
            WHERE r.role_name = 'shs_admin' AND u.account_status = 'active'
        ");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /**
     * Atomically provision the initial administrator inside a locked transaction
     */
    public static function createInitialAdmin(array $data): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            $roleStmt = $pdo->prepare("SELECT role_id FROM roles WHERE role_name = 'shs_admin' LIMIT 1 FOR UPDATE");
            $roleStmt->execute();
            $roleId = (int)$roleStmt->fetchColumn();

            if (!$roleId) {
                throw new \RuntimeException('Administrator role is not configured.');
            }

            $countStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role_id = :role_id");
            $countStmt->execute(['role_id' => $roleId]);
            if ((int)$countStmt->fetchColumn() > 0) {
                throw new \DomainException('Administrator provisioning is disabled because an administrator account already exists.');
            }

            $email = strtolower(trim($data['email']));
            $dupStmt = $pdo->prepare("SELECT 1 FROM users WHERE email = :email LIMIT 1");
            $dupStmt->execute(['email' => $email]);
            if ($dupStmt->fetchColumn() !== false) {
                throw new \InvalidArgumentException('Email is already taken.');
            }

            $stmt = $pdo->prepare("
                INSERT INTO users (role_id, full_name, email, password_hash, grade_level, section, account_status, created_at, updated_at)
                VALUES (:role_id, :full_name, :email, :password_hash, :grade_level, :section, 'active', NOW(), NOW())
            ");
            $stmt->execute([
                'role_id'       => $roleId,
                'full_name'     => trim($data['full_name']),
                'email'         => $email,
                'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
                'grade_level'   => trim($data['grade_level'] ?? 'Administration'),
                'section'       => trim($data['section'] ?? 'IT Operations')
            ]);

            $newId = (int)$pdo->lastInsertId();
            $pdo->commit();

            AuditLog::record($newId, 'STAFF_PROVISIONED', 'USER', $newId, "Initial administrator provisioned: {$email}");
            return $newId;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}

