<?php
/**
 * Knowledge Resource Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class KnowledgeResource
{
    public static function all(?string $category = null, ?string $type = null, ?string $search = null): array
    {
        $pdo = Database::pdo();
        $sql = "SELECT * FROM knowledge_library WHERE 1=1";
        $params = [];

        if ($category && $category !== 'All') {
            $sql .= " AND category = :cat";
            $params['cat'] = $category;
        }

        if ($type && $type !== 'All') {
            $sql .= " AND resource_type = :type";
            $params['type'] = $type;
        }

        if ($search && trim($search) !== '') {
            $sql .= " AND (title LIKE :search OR description LIKE :search OR link_or_content LIKE :search)";
            $params['search'] = '%' . trim($search) . '%';
        }

        $sql .= " ORDER BY resource_id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("SELECT * FROM knowledge_library WHERE resource_id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getCategories(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("SELECT DISTINCT category FROM knowledge_library ORDER BY category ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}

