<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\FallbackData;
use App\Services\UploadService;
use PDO;

class PropertyModel
{
    public static function search(array $filters = [], int $page = 1, int $perPage = 12, bool $publicOnly = true): array
    {
        if (!Database::isConnected()) {
            $all = FallbackData::properties();
            return [
                'items' => array_slice($all, 0, $perPage),
                'total' => count($all),
                'page' => 1,
                'per_page' => $perPage,
                'total_pages' => 1,
            ];
        }
        $pdo = Database::connection();
        $where = ['p.deleted_at IS NULL'];
        $params = [];

        if ($publicOnly) {
            $where[] = 'p.is_published = 1';
            if (SettingModel::get('enable_rentals', '1') !== '1') {
                $where[] = "p.purpose != 'locacao'";
            }
        }

        if (!empty($filters['q'])) {
            $where[] = '(p.title LIKE :q1 OR p.internal_code LIKE :q2 OR p.description LIKE :q3 OR c.name LIKE :q4 OR n.name LIKE :q5 OR pt.name LIKE :q6)';
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
            $params['q5'] = $like;
            $params['q6'] = $like;
        }

        if (!empty($filters['purpose'])) {
            if ($filters['purpose'] === 'venda') {
                $where[] = "p.purpose IN ('venda', 'venda_locacao')";
            } elseif ($filters['purpose'] === 'locacao') {
                $where[] = "p.purpose IN ('locacao', 'venda_locacao')";
            } else {
                $where[] = 'p.purpose = :purpose';
                $params['purpose'] = $filters['purpose'];
            }
        }

        if (!empty($filters['status'])) {
            $where[] = 'p.status = :status';
            $params['status'] = $filters['status'];
        }

        if (isset($filters['is_published']) && $filters['is_published'] !== '') {
            $where[] = 'p.is_published = :is_published';
            $params['is_published'] = (int) $filters['is_published'];
        }

        if (!empty($filters['featured'])) {
            $where[] = 'p.is_featured = 1';
        }

        if (!empty($filters['city_id'])) {
            $where[] = 'p.city_id = :city_id';
            $params['city_id'] = (int) $filters['city_id'];
        } elseif (!empty($filters['city_name'])) {
            $where[] = 'c.name = :city_name';
            $params['city_name'] = (string) $filters['city_name'];
        }

        if (!empty($filters['neighborhood_id'])) {
            $where[] = 'p.neighborhood_id = :neighborhood_id';
            $params['neighborhood_id'] = (int) $filters['neighborhood_id'];
        } elseif (!empty($filters['neighborhood_name'])) {
            $where[] = 'n.name = :neighborhood_name';
            $params['neighborhood_name'] = (string) $filters['neighborhood_name'];
        }

        if (!empty($filters['property_type_id'])) {
            $where[] = 'p.property_type_id = :property_type_id';
            $params['property_type_id'] = (int) $filters['property_type_id'];
        } elseif (!empty($filters['type_slug'])) {
            $where[] = 'pt.slug = :type_slug';
            $params['type_slug'] = (string) $filters['type_slug'];
        }

        if (!empty($filters['min_price'])) {
            $min = parse_decimal($filters['min_price']);
            if ($min !== null && $min > 0) {
                $where[] = 'COALESCE(p.price, p.rent_price, 0) >= :min_price';
                $params['min_price'] = $min;
            }
        }

        if (!empty($filters['max_price'])) {
            $max = parse_decimal($filters['max_price']);
            if ($max !== null && $max > 0) {
                $where[] = 'COALESCE(p.price, p.rent_price, 0) > 0 AND COALESCE(p.price, p.rent_price, 0) <= :max_price';
                $params['max_price'] = $max;
            }
        }

        if (!empty($filters['bedrooms'])) {
            $where[] = 'p.bedrooms >= :bedrooms';
            $params['bedrooms'] = (int) $filters['bedrooms'];
        }

        if (!empty($filters['broker_id'])) {
            $where[] = 'p.broker_id = :broker_id';
            $params['broker_id'] = (int) $filters['broker_id'];
        }

        if (!empty($filters['features']) && is_array($filters['features'])) {
            $featIds = array_values(array_filter(array_map('intval', $filters['features'])));
            if (!empty($featIds)) {
                $inPlaceholders = [];
                foreach ($featIds as $idx => $fid) {
                    $key = 'feat_' . $idx;
                    $inPlaceholders[] = ':' . $key;
                    $params[$key] = $fid;
                }
                $where[] = 'EXISTS (SELECT 1 FROM property_feature_rel pfr WHERE pfr.property_id = p.id AND pfr.feature_id IN (' . implode(',', $inPlaceholders) . '))';
            }
        }

        $whereSql = implode(' AND ', $where);

        $orderBy = match ($filters['sort'] ?? 'featured') {
            'price_asc' => 'COALESCE(p.price, p.rent_price, 999999999) ASC',
            'price_desc' => 'COALESCE(p.price, p.rent_price, 0) DESC',
            'area_desc' => 'COALESCE(p.built_area, p.land_area, 0) DESC',
            'recent' => 'p.created_at DESC',
            default => 'p.is_featured DESC, p.published_at DESC, p.id DESC',
        };

        $countSql = "SELECT COUNT(*)
                     FROM properties p
                     INNER JOIN cities c ON c.id = p.city_id
                     INNER JOIN property_types pt ON pt.id = p.property_type_id
                     LEFT JOIN neighborhoods n ON n.id = p.neighborhood_id
                     WHERE {$whereSql}";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*,
                       c.name AS city_name, c.uf AS city_uf,
                       n.name AS neighborhood_name,
                       pt.name AS type_name, pt.slug AS type_slug, pt.schema_type,
                       u.name AS broker_name, b.creci AS broker_creci,
                       (SELECT COALESCE(pi.webp_path, pi.file_path)
                        FROM property_images pi
                        WHERE pi.property_id = p.id
                        ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC
                        LIMIT 1) AS primary_image
                FROM properties p
                INNER JOIN cities c ON c.id = p.city_id
                INNER JOIN property_types pt ON pt.id = p.property_type_id
                LEFT JOIN neighborhoods n ON n.id = p.neighborhood_id
                LEFT JOIN brokers b ON b.id = p.broker_id
                LEFT JOIN users u ON u.id = b.user_id
                WHERE {$whereSql}
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public static function featured(int $limit = 6): array
    {
        return self::search(['featured' => true, 'status' => 'disponivel'], 1, $limit, true)['items'];
    }

    public static function findBySlug(string $slug, bool $publicOnly = true): ?array
    {
        if (!Database::isConnected()) {
            foreach (FallbackData::properties() as $fp) {
                if ($fp['slug'] === $slug) {
                    return $fp;
                }
            }
            return null;
        }
        $pdo = Database::connection();
        $sql = "SELECT p.*,
                       c.name AS city_name, c.uf AS city_uf,
                       n.name AS neighborhood_name,
                       pt.name AS type_name, pt.slug AS type_slug, pt.schema_type,
                       u.name AS broker_name, u.email AS broker_email, u.phone AS broker_phone,
                       b.creci AS broker_creci, b.whatsapp AS broker_whatsapp, b.photo AS broker_photo, b.bio AS broker_bio,
                       s.meta_title, s.meta_description, s.canonical_url, s.og_title, s.og_description, s.og_image, s.robots
                FROM properties p
                INNER JOIN cities c ON c.id = p.city_id
                INNER JOIN property_types pt ON pt.id = p.property_type_id
                LEFT JOIN neighborhoods n ON n.id = p.neighborhood_id
                LEFT JOIN brokers b ON b.id = p.broker_id
                LEFT JOIN users u ON u.id = b.user_id
                LEFT JOIN seo_metadata s ON s.entity_type = 'property' AND s.entity_id = p.id
                WHERE p.slug = :slug AND p.deleted_at IS NULL"
                . ($publicOnly ? ' AND p.is_published = 1' : '')
                . ' LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $row['images'] = self::images((int) $row['id']);
        $row['features'] = self::features((int) $row['id']);
        return $row;
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            "SELECT p.*,
                    c.name AS city_name, n.name AS neighborhood_name, pt.name AS type_name,
                    s.meta_title, s.meta_description, s.canonical_url, s.og_title, s.og_description, s.og_image, s.robots
             FROM properties p
             INNER JOIN cities c ON c.id = p.city_id
             INNER JOIN property_types pt ON pt.id = p.property_type_id
             LEFT JOIN neighborhoods n ON n.id = p.neighborhood_id
             LEFT JOIN seo_metadata s ON s.entity_type = 'property' AND s.entity_id = p.id
             WHERE p.id = :id AND p.deleted_at IS NULL
             LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $row['images'] = self::images($id);
        $row['features'] = self::features($id);
        $row['feature_ids'] = array_map(static fn($f) => (int) $f['id'], $row['features']);
        return $row;
    }

    public static function images(int $propertyId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT * FROM property_images WHERE property_id = :id ORDER BY is_primary DESC, sort_order ASC, id ASC'
        );
        $stmt->execute(['id' => $propertyId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function features(int $propertyId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT pf.*
             FROM property_features pf
             INNER JOIN property_feature_rel pfr ON pfr.feature_id = pf.id
             WHERE pfr.property_id = :id
             ORDER BY pf.name ASC'
        );
        $stmt->execute(['id' => $propertyId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function related(array $property, int $limit = 3): array
    {
        if (!Database::isConnected()) {
            return array_values(array_filter(FallbackData::properties(), static fn($p) => $p['id'] !== $property['id']));
        }
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            "SELECT p.*, c.name AS city_name, n.name AS neighborhood_name, pt.name AS type_name,
                    (SELECT COALESCE(pi.webp_path, pi.file_path) FROM property_images pi WHERE pi.property_id = p.id ORDER BY pi.is_primary DESC, pi.sort_order ASC LIMIT 1) AS primary_image
             FROM properties p
             INNER JOIN cities c ON c.id = p.city_id
             INNER JOIN property_types pt ON pt.id = p.property_type_id
             LEFT JOIN neighborhoods n ON n.id = p.neighborhood_id
             WHERE p.id != :id AND p.is_published = 1 AND p.deleted_at IS NULL AND p.status = 'disponivel'
             ORDER BY (p.city_id = :city_id) DESC, (p.property_type_id = :type_id) DESC, p.is_featured DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':id', (int) $property['id'], PDO::PARAM_INT);
        $stmt->bindValue(':city_id', (int) $property['city_id'], PDO::PARAM_INT);
        $stmt->bindValue(':type_id', (int) $property['property_type_id'], PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function incrementViews(int $id): void
    {
        if (!Database::isConnected()) {
            return;
        }
        try {
            $pdo = Database::connection();
            $stmt = $pdo->prepare('UPDATE properties SET views_count = views_count + 1 WHERE id = :id');
            $stmt->execute(['id' => $id]);
        } catch (\Throwable) {
        }
    }

    public static function allForSelect(): array
    {
        if (!Database::isConnected()) {
            return [];
        }
        $pdo = Database::connection();
        return $pdo->query(
            'SELECT id, internal_code, title, status FROM properties WHERE deleted_at IS NULL ORDER BY id DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function allPublishedForSitemap(): array
    {
        if (!Database::isConnected()) {
            return FallbackData::properties();
        }
        $pdo = Database::connection();
        return $pdo->query(
            'SELECT slug, title, updated_at, published_at, internal_code FROM properties WHERE is_published = 1 AND deleted_at IS NULL ORDER BY updated_at DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function generateUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $pdo = Database::connection();
        $slug = slugify($base);
        $candidate = $slug;
        $counter = 2;

        while (true) {
            $sql = 'SELECT id FROM properties WHERE slug = :slug' . ($ignoreId ? ' AND id != :id' : '') . ' LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $params = ['slug' => $candidate];
            if ($ignoreId) {
                $params['id'] = $ignoreId;
            }
            $stmt->execute($params);
            if (!$stmt->fetch()) {
                return $candidate;
            }
            $candidate = $slug . '-' . $counter++;
        }
    }

    public static function create(array $data, int $userId): int
    {
        $pdo = Database::connection();
        $code = strtoupper(trim((string) ($data['internal_code'] ?? '')));
        if ($code === '') {
            $code = 'LUX-' . str_pad((string) random_int(100, 9999), 4, '0', STR_PAD_LEFT);
        }

        $slug = self::generateUniqueSlug((string) ($data['slug'] ?: $data['title']));
        $isPublished = !empty($data['is_published']) ? 1 : 0;

        $cityStmt = $pdo->prepare('SELECT state, uf FROM cities WHERE id = :id');
        $cityStmt->execute(['id' => (int) $data['city_id']]);
        $cityRow = $cityStmt->fetch(PDO::FETCH_ASSOC) ?: ['state' => 'Espírito Santo', 'uf' => 'ES'];

        $stmt = $pdo->prepare(
            'INSERT INTO properties (
                internal_code, title, slug, subtitle, description, highlights,
                property_type_id, purpose, price, rent_price, previous_price, price_on_request,
                condo_fee, iptu_annual, built_area, land_area,
                bedrooms, suites, bathrooms, parking_spaces,
                address, address_number, address_complement, neighborhood_id, city_id, state, uf, zipcode,
                latitude, longitude, video_url, virtual_tour_url, badge_label,
                is_featured, is_published, is_demo, status, broker_id, published_at, created_by
            ) VALUES (
                :internal_code, :title, :slug, :subtitle, :description, :highlights,
                :property_type_id, :purpose, :price, :rent_price, :previous_price, :price_on_request,
                :condo_fee, :iptu_annual, :built_area, :land_area,
                :bedrooms, :suites, :bathrooms, :parking_spaces,
                :address, :address_number, :address_complement, :neighborhood_id, :city_id, :state, :uf, :zipcode,
                :latitude, :longitude, :video_url, :virtual_tour_url, :badge_label,
                :is_featured, :is_published, :is_demo, :status, :broker_id, :published_at, :created_by
            )'
        );

        $stmt->execute([
            'internal_code' => $code,
            'title' => trim((string) $data['title']),
            'slug' => $slug,
            'subtitle' => trim((string) ($data['subtitle'] ?? '')) ?: null,
            'description' => sanitize_rich_html((string) ($data['description'] ?? '')),
            'highlights' => trim((string) ($data['highlights'] ?? '')) ?: null,
            'property_type_id' => (int) $data['property_type_id'],
            'purpose' => in_array($data['purpose'] ?? 'venda', ['venda', 'locacao', 'venda_locacao'], true) ? $data['purpose'] : 'venda',
            'price' => parse_decimal($data['price'] ?? null),
            'rent_price' => parse_decimal($data['rent_price'] ?? null),
            'previous_price' => parse_decimal($data['previous_price'] ?? null),
            'price_on_request' => !empty($data['price_on_request']) ? 1 : 0,
            'condo_fee' => parse_decimal($data['condo_fee'] ?? null),
            'iptu_annual' => parse_decimal($data['iptu_annual'] ?? null),
            'built_area' => parse_decimal($data['built_area'] ?? null),
            'land_area' => parse_decimal($data['land_area'] ?? null),
            'bedrooms' => max(0, (int) ($data['bedrooms'] ?? 0)),
            'suites' => max(0, (int) ($data['suites'] ?? 0)),
            'bathrooms' => max(0, (int) ($data['bathrooms'] ?? 0)),
            'parking_spaces' => max(0, (int) ($data['parking_spaces'] ?? 0)),
            'address' => trim((string) ($data['address'] ?? '')) ?: null,
            'address_number' => trim((string) ($data['address_number'] ?? '')) ?: null,
            'address_complement' => trim((string) ($data['address_complement'] ?? '')) ?: null,
            'neighborhood_id' => !empty($data['neighborhood_id']) ? (int) $data['neighborhood_id'] : null,
            'city_id' => (int) $data['city_id'],
            'state' => $cityRow['state'],
            'uf' => $cityRow['uf'],
            'zipcode' => trim((string) ($data['zipcode'] ?? '')) ?: null,
            'latitude' => parse_decimal($data['latitude'] ?? null),
            'longitude' => parse_decimal($data['longitude'] ?? null),
            'video_url' => trim((string) ($data['video_url'] ?? '')) ?: null,
            'virtual_tour_url' => trim((string) ($data['virtual_tour_url'] ?? '')) ?: null,
            'badge_label' => trim((string) ($data['badge_label'] ?? '')) ?: null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'is_published' => $isPublished,
            'is_demo' => !empty($data['is_demo']) ? 1 : 0,
            'status' => in_array($data['status'] ?? 'disponivel', ['disponivel', 'reservado', 'vendido', 'alugado'], true) ? $data['status'] : 'disponivel',
            'broker_id' => !empty($data['broker_id']) ? (int) $data['broker_id'] : null,
            'published_at' => $isPublished ? date('Y-m-d H:i:s') : null,
            'created_by' => $userId,
        ]);

        $propertyId = (int) $pdo->lastInsertId();
        self::syncFeatures($propertyId, (array) ($data['features'] ?? []));
        SeoModel::save('property', $propertyId, $data);

        return $propertyId;
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $existing = self::find($id);
        if (!$existing) {
            return;
        }

        $slug = self::generateUniqueSlug((string) ($data['slug'] ?: $data['title']), $id);
        $isPublished = !empty($data['is_published']) ? 1 : 0;
        $publishedAt = $existing['published_at'];
        if ($isPublished && !$publishedAt) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        $cityStmt = $pdo->prepare('SELECT state, uf FROM cities WHERE id = :id');
        $cityStmt->execute(['id' => (int) $data['city_id']]);
        $cityRow = $cityStmt->fetch(PDO::FETCH_ASSOC) ?: ['state' => 'Espírito Santo', 'uf' => 'ES'];

        $stmt = $pdo->prepare(
            'UPDATE properties SET
                internal_code = :internal_code,
                title = :title,
                slug = :slug,
                subtitle = :subtitle,
                description = :description,
                highlights = :highlights,
                property_type_id = :property_type_id,
                purpose = :purpose,
                price = :price,
                rent_price = :rent_price,
                previous_price = :previous_price,
                price_on_request = :price_on_request,
                condo_fee = :condo_fee,
                iptu_annual = :iptu_annual,
                built_area = :built_area,
                land_area = :land_area,
                bedrooms = :bedrooms,
                suites = :suites,
                bathrooms = :bathrooms,
                parking_spaces = :parking_spaces,
                address = :address,
                address_number = :address_number,
                address_complement = :address_complement,
                neighborhood_id = :neighborhood_id,
                city_id = :city_id,
                state = :state,
                uf = :uf,
                zipcode = :zipcode,
                latitude = :latitude,
                longitude = :longitude,
                video_url = :video_url,
                virtual_tour_url = :virtual_tour_url,
                badge_label = :badge_label,
                is_featured = :is_featured,
                is_published = :is_published,
                is_demo = :is_demo,
                status = :status,
                broker_id = :broker_id,
                published_at = :published_at
             WHERE id = :id'
        );

        $stmt->execute([
            'internal_code' => strtoupper(trim((string) $data['internal_code'])),
            'title' => trim((string) $data['title']),
            'slug' => $slug,
            'subtitle' => trim((string) ($data['subtitle'] ?? '')) ?: null,
            'description' => sanitize_rich_html((string) ($data['description'] ?? '')),
            'highlights' => trim((string) ($data['highlights'] ?? '')) ?: null,
            'property_type_id' => (int) $data['property_type_id'],
            'purpose' => in_array($data['purpose'] ?? 'venda', ['venda', 'locacao', 'venda_locacao'], true) ? $data['purpose'] : 'venda',
            'price' => parse_decimal($data['price'] ?? null),
            'rent_price' => parse_decimal($data['rent_price'] ?? null),
            'previous_price' => parse_decimal($data['previous_price'] ?? null),
            'price_on_request' => !empty($data['price_on_request']) ? 1 : 0,
            'condo_fee' => parse_decimal($data['condo_fee'] ?? null),
            'iptu_annual' => parse_decimal($data['iptu_annual'] ?? null),
            'built_area' => parse_decimal($data['built_area'] ?? null),
            'land_area' => parse_decimal($data['land_area'] ?? null),
            'bedrooms' => max(0, (int) ($data['bedrooms'] ?? 0)),
            'suites' => max(0, (int) ($data['suites'] ?? 0)),
            'bathrooms' => max(0, (int) ($data['bathrooms'] ?? 0)),
            'parking_spaces' => max(0, (int) ($data['parking_spaces'] ?? 0)),
            'address' => trim((string) ($data['address'] ?? '')) ?: null,
            'address_number' => trim((string) ($data['address_number'] ?? '')) ?: null,
            'address_complement' => trim((string) ($data['address_complement'] ?? '')) ?: null,
            'neighborhood_id' => !empty($data['neighborhood_id']) ? (int) $data['neighborhood_id'] : null,
            'city_id' => (int) $data['city_id'],
            'state' => $cityRow['state'],
            'uf' => $cityRow['uf'],
            'zipcode' => trim((string) ($data['zipcode'] ?? '')) ?: null,
            'latitude' => parse_decimal($data['latitude'] ?? null),
            'longitude' => parse_decimal($data['longitude'] ?? null),
            'video_url' => trim((string) ($data['video_url'] ?? '')) ?: null,
            'virtual_tour_url' => trim((string) ($data['virtual_tour_url'] ?? '')) ?: null,
            'badge_label' => trim((string) ($data['badge_label'] ?? '')) ?: null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'is_published' => $isPublished,
            'is_demo' => !empty($data['is_demo']) ? 1 : 0,
            'status' => in_array($data['status'] ?? 'disponivel', ['disponivel', 'reservado', 'vendido', 'alugado'], true) ? $data['status'] : 'disponivel',
            'broker_id' => !empty($data['broker_id']) ? (int) $data['broker_id'] : null,
            'published_at' => $publishedAt,
            'id' => $id,
        ]);

        self::syncFeatures($id, (array) ($data['features'] ?? []));
        SeoModel::save('property', $id, $data);
    }

    public static function syncFeatures(int $propertyId, array $featureIds): void
    {
        $pdo = Database::connection();
        $del = $pdo->prepare('DELETE FROM property_feature_rel WHERE property_id = :id');
        $del->execute(['id' => $propertyId]);

        $ins = $pdo->prepare('INSERT IGNORE INTO property_feature_rel (property_id, feature_id) VALUES (:pid, :fid)');
        foreach ($featureIds as $fid) {
            $fid = (int) $fid;
            if ($fid > 0) {
                $ins->execute(['pid' => $propertyId, 'fid' => $fid]);
            }
        }
    }

    public static function addImage(int $propertyId, array $uploaded, string $altText = '', bool $isPrimary = false): int
    {
        $pdo = Database::connection();
        if ($isPrimary) {
            $pdo->prepare('UPDATE property_images SET is_primary = 0 WHERE property_id = :pid')->execute(['pid' => $propertyId]);
        } else {
            $cnt = $pdo->prepare('SELECT COUNT(*) FROM property_images WHERE property_id = :pid');
            $cnt->execute(['pid' => $propertyId]);
            if ((int) $cnt->fetchColumn() === 0) {
                $isPrimary = true;
            }
        }

        $maxOrder = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM property_images WHERE property_id = :pid');
        $maxOrder->execute(['pid' => $propertyId]);
        $sortOrder = (int) $maxOrder->fetchColumn();

        $stmt = $pdo->prepare(
            'INSERT INTO property_images (property_id, file_path, webp_path, alt_text, is_primary, sort_order)
             VALUES (:pid, :file_path, :webp_path, :alt_text, :is_primary, :sort_order)'
        );
        $stmt->execute([
            'pid' => $propertyId,
            'file_path' => $uploaded['file_path'],
            'webp_path' => $uploaded['webp_path'] ?? null,
            'alt_text' => $altText ?: ($uploaded['original_name'] ?? 'Foto do imóvel'),
            'is_primary' => $isPrimary ? 1 : 0,
            'sort_order' => $sortOrder,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function setPrimaryImage(int $propertyId, int $imageId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE property_images SET is_primary = 0 WHERE property_id = :pid')->execute(['pid' => $propertyId]);
        $pdo->prepare('UPDATE property_images SET is_primary = 1 WHERE id = :id AND property_id = :pid')->execute([
            'id' => $imageId,
            'pid' => $propertyId,
        ]);
    }

    public static function deleteImage(int $propertyId, int $imageId): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM property_images WHERE id = :id AND property_id = :pid');
        $stmt->execute(['id' => $imageId, 'pid' => $propertyId]);
        $img = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$img) {
            return;
        }
        $pdo->prepare('DELETE FROM property_images WHERE id = :id')->execute(['id' => $imageId]);
        UploadService::deletePublicFile($img['file_path']);
        UploadService::deletePublicFile($img['webp_path']);
    }

    public static function togglePublish(int $id): ?int
    {
        $prop = self::find($id);
        if (!$prop) {
            return null;
        }
        $newVal = empty($prop['is_published']) ? 1 : 0;
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'UPDATE properties SET is_published = :pub, published_at = COALESCE(published_at, :now) WHERE id = :id'
        );
        $stmt->execute(['pub' => $newVal, 'now' => date('Y-m-d H:i:s'), 'id' => $id]);
        return $newVal;
    }

    public static function softDelete(int $id): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('UPDATE properties SET deleted_at = :now, is_published = 0 WHERE id = :id');
        $stmt->execute(['now' => date('Y-m-d H:i:s'), 'id' => $id]);
    }

    public static function dashboardStats(): array
    {
        $pdo = Database::connection();
        $row = $pdo->query(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN is_published = 1 THEN 1 ELSE 0 END) AS published,
                SUM(CASE WHEN status = 'disponivel' THEN 1 ELSE 0 END) AS available,
                SUM(CASE WHEN status = 'vendido' THEN 1 ELSE 0 END) AS sold,
                SUM(CASE WHEN status = 'alugado' THEN 1 ELSE 0 END) AS rented,
                SUM(CASE WHEN status = 'reservado' THEN 1 ELSE 0 END) AS reserved,
                SUM(CASE WHEN is_featured = 1 AND is_published = 1 THEN 1 ELSE 0 END) AS featured
             FROM properties
             WHERE deleted_at IS NULL"
        )->fetch(PDO::FETCH_ASSOC);

        return array_map(static fn($v) => (int) ($v ?? 0), $row ?: []);
    }
}
