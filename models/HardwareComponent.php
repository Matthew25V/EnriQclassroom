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
}

