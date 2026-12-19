<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\FallbackData;
use PDO;

class PageModel
{
    public static function all(?string $type = null): array
    {
        if (!Database::isConnected()) {
            return FallbackData::localPages();
        }
        $pdo = Database::connection();
        $sql = 'SELECT p.*, s.meta_title, s.meta_description
                FROM website_pages p
                LEFT JOIN seo_metadata s ON s.entity_type = \'page\' AND s.entity_id = p.id';
        $params = [];
        if ($type !== null) {
            $sql .= ' WHERE p.page_type = :type';
            $params['type'] = $type;
        }
        $sql .= ' ORDER BY p.page_type ASC, p.title ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function publishedLocalSeo(): array
    {
        if (!Database::isConnected()) {
            return FallbackData::localPages();
        }
        $pdo = Database::connection();
        $stmt = $pdo->query(
            "SELECT * FROM website_pages WHERE page_type = 'local_seo' AND is_published = 1 ORDER BY id ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findBySlug(string $slug, bool $onlyPublished = true): ?array
    {
        if (!Database::isConnected()) {
            foreach (FallbackData::localPages() as $lp) {
                if ($lp['slug'] === $slug) {
                    return $lp;
                }
            }
            if ($slug === 'sobre') {
                return [
                    'slug' => 'sobre',
                    'title' => 'Sobre a Luxor Negócios Imobiliários',
                    'subtitle' => 'Representação patrimonial, estratégia comercial e atendimento reservado.',
                    'content_html' => '<p>A <strong>LUXOR — Negócios Imobiliários</strong> (CRECI/ES 12.242-J) atua no mercado imobiliário capixaba com foco em imóveis selecionados, avaliação criteriosa e condução segura de cada negociação.</p>',
                ];
            }
            if (in_array($slug, ['politica-de-privacidade', 'politica-de-cookies', 'termos-de-uso'], true)) {
                return [
                    'slug' => $slug,
                    'title' => ucwords(str_replace('-', ' ', $slug)),
                    'subtitle' => 'Conformidade LGPD — LUXOR Negócios Imobiliários.',
                    'content_html' => '<p>A LUXOR Negócios Imobiliários trata dados pessoais com transparência e segurança conforme a LGPD (Lei nº 13.709/2018). Contato: contato@imoveisluxor.com.br.</p>',
                    'updated_at' => date('Y-m-d'),
                ];
            }
            return null;
        }
        $pdo = Database::connection();
        $sql = 'SELECT p.*, s.meta_title, s.meta_description, s.canonical_url, s.og_title, s.og_description, s.og_image, s.robots, s.schema_type
                FROM website_pages p
                LEFT JOIN seo_metadata s ON s.entity_type = \'page\' AND s.entity_id = p.id
                WHERE p.slug = :slug';
        if ($onlyPublished) {
            $sql .= ' AND p.is_published = 1';
        }
        $sql .= ' LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT p.*, s.meta_title, s.meta_description, s.canonical_url, s.og_title, s.og_description, s.og_image, s.robots, s.schema_type
             FROM website_pages p
             LEFT JOIN seo_metadata s ON s.entity_type = \'page\' AND s.entity_id = p.id
             WHERE p.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function create(array $data, int $userId): int
    {
        $pdo = Database::connection();
        $slug = slugify((string) ($data['slug'] ?: $data['title']));
        $stmt = $pdo->prepare(
            'INSERT INTO website_pages
             (slug, title, subtitle, page_type, hero_image, content_html, city_filter, neighborhood_filter, purpose_filter, type_filter, is_published, is_system, updated_by)
             VALUES (:slug, :title, :subtitle, :page_type, :hero_image, :content_html, :city_filter, :neighborhood_filter, :purpose_filter, :type_filter, :is_published, 0, :updated_by)'
        );
        $stmt->execute([
            'slug' => $slug,
            'title' => trim((string) $data['title']),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')) ?: null,
            'page_type' => in_array($data['page_type'] ?? '', ['institutional', 'legal', 'local_seo', 'landing'], true) ? $data['page_type'] : 'local_seo',
            'hero_image' => trim((string) ($data['hero_image'] ?? '')) ?: null,
            'content_html' => sanitize_rich_html((string) ($data['content_html'] ?? '')),
            'city_filter' => trim((string) ($data['city_filter'] ?? '')) ?: null,
            'neighborhood_filter' => trim((string) ($data['neighborhood_filter'] ?? '')) ?: null,
            'purpose_filter' => trim((string) ($data['purpose_filter'] ?? '')) ?: null,
            'type_filter' => trim((string) ($data['type_filter'] ?? '')) ?: null,
            'is_published' => !empty($data['is_published']) ? 1 : 0,
            'updated_by' => $userId,
        ]);
        $id = (int) $pdo->lastInsertId();
        SeoModel::save('page', $id, $data);
        return $id;
    }

    public static function update(int $id, array $data, int $userId): void
    {
        $pdo = Database::connection();
        $page = self::find($id);
        if (!$page) {
            return;
        }
        $slug = !empty($page['is_system'])
            ? $page['slug']
            : slugify((string) ($data['slug'] ?: $data['title']));

        $stmt = $pdo->prepare(
            'UPDATE website_pages
             SET slug = :slug,
                 title = :title,
                 subtitle = :subtitle,
                 hero_image = :hero_image,
                 content_html = :content_html,
                 city_filter = :city_filter,
                 neighborhood_filter = :neighborhood_filter,
                 purpose_filter = :purpose_filter,
                 type_filter = :type_filter,
                 is_published = :is_published,
                 updated_by = :updated_by
             WHERE id = :id'
        );
        $stmt->execute([
            'slug' => $slug,
            'title' => trim((string) $data['title']),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')) ?: null,
            'hero_image' => trim((string) ($data['hero_image'] ?? '')) ?: null,
            'content_html' => sanitize_rich_html((string) ($data['content_html'] ?? '')),
            'city_filter' => trim((string) ($data['city_filter'] ?? '')) ?: null,
            'neighborhood_filter' => trim((string) ($data['neighborhood_filter'] ?? '')) ?: null,
            'purpose_filter' => trim((string) ($data['purpose_filter'] ?? '')) ?: null,
            'type_filter' => trim((string) ($data['type_filter'] ?? '')) ?: null,
            'is_published' => !empty($data['is_published']) ? 1 : 0,
            'updated_by' => $userId,
            'id' => $id,
        ]);

        SeoModel::save('page', $id, $data);
    }

    public static function delete(int $id): bool
    {
        $page = self::find($id);
        if (!$page || !empty($page['is_system'])) {
            return false;
        }
        $pdo = Database::connection();
        $stmt = $pdo->prepare('DELETE FROM website_pages WHERE id = :id AND is_system = 0');
        return $stmt->execute(['id' => $id]);
    }
}
