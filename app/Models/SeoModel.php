<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class SeoModel
{
    public static function find(string $entityType, int $entityId): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT * FROM seo_metadata WHERE entity_type = :type AND entity_id = :id LIMIT 1'
        );
        $stmt->execute(['type' => $entityType, 'id' => $entityId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function save(string $entityType, int $entityId, array $data): void
    {
        $pdo = Database::connection();
        $existing = self::find($entityType, $entityId);
        $now = date('Y-m-d H:i:s');

        $params = [
            'meta_title' => trim((string) ($data['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($data['meta_description'] ?? '')) ?: null,
            'canonical_url' => trim((string) ($data['canonical_url'] ?? '')) ?: null,
            'og_title' => trim((string) ($data['og_title'] ?? '')) ?: null,
            'og_description' => trim((string) ($data['og_description'] ?? '')) ?: null,
            'og_image' => trim((string) ($data['og_image'] ?? '')) ?: null,
            'robots' => trim((string) ($data['robots'] ?? 'index, follow')) ?: 'index, follow',
            'schema_type' => trim((string) ($data['schema_type'] ?? '')) ?: null,
            'updated_at' => $now,
        ];

        if ($existing) {
            $params['id'] = (int) $existing['id'];
            $stmt = $pdo->prepare(
                'UPDATE seo_metadata
                 SET meta_title = :meta_title,
                     meta_description = :meta_description,
                     canonical_url = :canonical_url,
                     og_title = :og_title,
                     og_description = :og_description,
                     og_image = :og_image,
                     robots = :robots,
                     schema_type = :schema_type,
                     updated_at = :updated_at
                 WHERE id = :id'
            );
            $stmt->execute($params);
        } else {
            $params['entity_type'] = $entityType;
            $params['entity_id'] = $entityId;
            $stmt = $pdo->prepare(
                'INSERT INTO seo_metadata
                 (entity_type, entity_id, meta_title, meta_description, canonical_url, og_title, og_description, og_image, robots, schema_type, updated_at)
                 VALUES (:entity_type, :entity_id, :meta_title, :meta_description, :canonical_url, :og_title, :og_description, :og_image, :robots, :schema_type, :updated_at)'
            );
            $stmt->execute($params);
        }
    }
}
