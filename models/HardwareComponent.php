<?php
/**
 * Hardware Component Model
 */

declare(strict_types=1);

namespace EnriKlassroom\Models;

use EnriKlassroom\Config\Database;
use PDO;

class HardwareComponent
{
    public static function all(): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query("SELECT * FROM hardware_components ORDER BY component_id ASC");
        $components = $stmt->fetchAll();

        foreach ($components as &$comp) {
            $comp['specs'] = !empty($comp['specs_json']) ? json_decode($comp['specs_json'], true) : [];
        }

        return $components;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare("SELECT * FROM hardware_components WHERE component_id = :id");
        $stmt->execute(['id' => $id]);
        $comp = $stmt->fetch();
        if ($comp) {
            $comp['specs'] = !empty($comp['specs_json']) ? json_decode($comp['specs_json'], true) : [];
            return $comp;
        }
        return null;
    }
}

