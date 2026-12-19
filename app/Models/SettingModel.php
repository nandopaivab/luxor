<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class SettingModel
{
    private static ?array $cache = null;

    public static function allAssoc(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        if (!Database::isConnected()) {
            self::$cache = [
                'company_name' => 'LUXOR — Negócios Imobiliários',
                'company_legal_name' => 'Luxor Empreendimentos Imobiliários',
                'company_creci' => 'CRECI/ES 12.242-J',
                'company_tagline' => 'Seu patrimônio merece uma representação à altura.',
                'company_phone' => '(27) 9.9696-8825',
                'company_whatsapp' => '5527996968825',
                'company_email' => 'contato@imoveisluxor.com.br',
                'company_address' => 'Vitória — Espírito Santo',
                'company_city' => 'Vitória',
                'company_state' => 'ES',
                'social_instagram' => 'https://www.instagram.com/imoveisluxorbr',
                'social_youtube' => 'https://www.youtube.com/@ImoveisLuxor',
                'enable_rentals' => '1',
                'seo_site_title' => 'LUXOR — Negócios Imobiliários | Imóveis de Alto Padrão no Espírito Santo',
                'seo_site_description' => 'Representação patrimonial, venda e avaliação de imóveis de alto padrão em Vitória, Vila Velha, Guarapari e Espírito Santo. CRECI/ES 12.242-J.',
            ];
            return self::$cache;
        }
        try {
            $pdo = Database::connection();
            $rows = $pdo->query('SELECT setting_key, setting_value FROM website_settings')->fetchAll(PDO::FETCH_ASSOC);
            $assoc = [];
            foreach ($rows as $row) {
                $assoc[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
            }
            self::$cache = $assoc;
            return $assoc;
        } catch (\Throwable) {
            return [
                'company_name' => 'LUXOR — Negócios Imobiliários',
                'company_creci' => 'CRECI/ES 12.242-J',
                'company_tagline' => 'Seu patrimônio merece uma representação à altura.',
                'company_phone' => '(27) 9.9696-8825',
                'company_whatsapp' => '5527996968825',
                'company_email' => 'contato@imoveisluxor.com.br',
                'enable_rentals' => '1',
            ];
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        $all = self::allAssoc();
        return $all[$key] ?? $default;
    }

    public static function allGrouped(): array
    {
        $pdo = Database::connection();
        $rows = $pdo->query('SELECT * FROM website_settings ORDER BY setting_group, id')->fetchAll(PDO::FETCH_ASSOC);
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['setting_group']][] = $row;
        }
        return $grouped;
    }

    public static function updateMany(array $pairs): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'UPDATE website_settings SET setting_value = :val, updated_at = :now WHERE setting_key = :key'
        );
        $now = date('Y-m-d H:i:s');
        foreach ($pairs as $key => $val) {
            $stmt->execute([
                'val' => trim((string) $val),
                'now' => $now,
                'key' => (string) $key,
            ]);
        }
        self::$cache = null;
    }
}
