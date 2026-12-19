<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\FallbackData;
use PDO;

class CatalogModel
{
    public static function cities(bool $onlyActive = true): array
    {
        if (!Database::isConnected()) {
            return FallbackData::cities();
        }
        $pdo = Database::connection();
        $sql = 'SELECT * FROM cities' . ($onlyActive ? ' WHERE is_active = 1' : '') . ' ORDER BY name ASC';
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function neighborhoods(?int $cityId = null, bool $onlyActive = true): array
    {
        if (!Database::isConnected()) {
            return [];
        }
        $pdo = Database::connection();
        $where = [];
        $params = [];
        if ($onlyActive) {
            $where[] = 'n.is_active = 1';
        }
        if ($cityId !== null && $cityId > 0) {
            $where[] = 'n.city_id = :city_id';
            $params['city_id'] = $cityId;
        }
        $sql = 'SELECT n.*, c.name AS city_name, c.uf
                FROM neighborhoods n
                INNER JOIN cities c ON c.id = n.city_id'
                . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
                . ' ORDER BY c.name ASC, n.name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function propertyTypes(bool $onlyActive = true): array
    {
        if (!Database::isConnected()) {
            return FallbackData::propertyTypes();
        }
        $pdo = Database::connection();
        $sql = 'SELECT * FROM property_types' . ($onlyActive ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order ASC, name ASC';
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function propertyFeatures(bool $onlyActive = true): array
    {
        if (!Database::isConnected()) {
            return [];
        }
        $pdo = Database::connection();
        $sql = 'SELECT * FROM property_features' . ($onlyActive ? ' WHERE is_active = 1' : '') . ' ORDER BY category ASC, name ASC';
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function createCity(string $name, string $state, string $uf): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('INSERT INTO cities (name, slug, state, uf, is_active) VALUES (:name, :slug, :state, :uf, 1)');
        $stmt->execute([
            'name' => trim($name),
            'slug' => slugify($name),
            'state' => trim($state),
            'uf' => strtoupper(substr(trim($uf), 0, 2)),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function createNeighborhood(int $cityId, string $name): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('INSERT INTO neighborhoods (city_id, name, slug, is_active) VALUES (:city_id, :name, :slug, 1)');
        $stmt->execute([
            'city_id' => $cityId,
            'name' => trim($name),
            'slug' => slugify($name),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function createFeature(string $name, string $category = 'diferenciais'): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('INSERT INTO property_features (name, slug, category, is_active) VALUES (:name, :slug, :category, 1)');
        $stmt->execute([
            'name' => trim($name),
            'slug' => slugify($name),
            'category' => trim($category),
        ]);
        return (int) $pdo->lastInsertId();
    }
}
