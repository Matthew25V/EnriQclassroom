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
            $term = '%' . addcslashes(trim($search), '%_\\') . '%';
            $sql .= " AND (title LIKE :search1 ESCAPE '\\\\' OR description LIKE :search2 ESCAPE '\\\\' OR link_or_content LIKE :search3 ESCAPE '\\\\')";
            $params['search1'] = $term;
            $params['search2'] = $term;
            $params['search3'] = $term;
        }

        $sql .= " ORDER BY resource_id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getCategories(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("SELECT DISTINCT category FROM knowledge_library ORDER BY category ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}

