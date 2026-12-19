<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Session;

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('app_config')) {
    function app_config(?string $key = null, mixed $default = null): mixed
    {
        static $config = null;
        if ($config === null) {
            $config = require LUXOR_ROOT . '/config/app.php';
        }
        if ($key === null) {
            return $config;
        }
        $segments = explode('.', $key);
        $current = $config;
        foreach ($segments as $segment) {
            if (!is_array($current) || !array_key_exists($segment, $current)) {
                return $default;
            }
            $current = $current[$segment];
        }
        return $current;
    }
}

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        $configured = rtrim((string) app_config('url', ''), '/');
        if ($configured === '') {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $configured = $scheme . '://' . $host;
        }
        if ($path === '' || $path === '/') {
            return $configured . '/';
        }
        return $configured . '/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        if ($path === '' || $path === '/') {
            return '/';
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('old')) {
    function old(string $key, string $default = ''): string
    {
        return Session::old($key, $default);
    }
}

if (!function_exists('format_money')) {
    function format_money(mixed $value, bool $showOnRequest = false): string
    {
        if ($value === null || $value === '' || (float) $value <= 0) {
            return $showOnRequest ? 'Sob consulta' : 'R$ 0,00';
        }
        return 'R$ ' . number_format((float) $value, 2, ',', '.');
    }
}

if (!function_exists('format_area')) {
    function format_area(mixed $value): string
    {
        if ($value === null || $value === '' || (float) $value <= 0) {
            return '—';
        }
        $num = (float) $value;
        $decimals = (abs($num - round($num)) < 0.005) ? 0 : 2;
        return number_format($num, $decimals, ',', '.') . ' m²';
    }
}

if (!function_exists('parse_decimal')) {
    function parse_decimal(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }
        $str = trim((string) $value);
        if ($str === '') {
            return null;
        }
        $str = preg_replace('/[^\d.,-]/', '', $str) ?? '';
        if ($str === '') {
            return null;
        }
        if (str_contains($str, ',') && str_contains($str, '.')) {
            $str = str_replace('.', '', $str);
            $str = str_replace(',', '.', $str);
        } elseif (str_contains($str, ',')) {
            $str = str_replace(',', '.', $str);
        }
        return is_numeric($str) ? (float) $str : null;
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = trim($text);
        $replacements = [
            'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a',
            'Á'=>'a','À'=>'a','Ã'=>'a','Â'=>'a','Ä'=>'a',
            'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'É'=>'e','È'=>'e','Ê'=>'e','Ë'=>'e',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
            'Í'=>'i','Ì'=>'i','Î'=>'i','Ï'=>'i',
            'ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o',
            'Ó'=>'o','Ò'=>'o','Õ'=>'o','Ô'=>'o','Ö'=>'o',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
            'Ú'=>'u','Ù'=>'u','Û'=>'u','Ü'=>'u',
            'ç'=>'c','Ç'=>'c','ñ'=>'n','Ñ'=>'n',
        ];
        $text = strtr($text, $replacements);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        $text = trim($text, '-');
        return $text !== '' ? $text : 'imovel';
    }
}

if (!function_exists('clean_phone')) {
    function clean_phone(?string $phone): string
    {
        return preg_replace('/\D+/', '', (string) $phone) ?? '';
    }
}

if (!function_exists('whatsapp_url')) {
    function whatsapp_url(string $number, string $message): string
    {
        $digits = clean_phone($number);
        if ($digits !== '' && !str_starts_with($digits, '55') && strlen($digits) <= 11) {
            $digits = '55' . $digits;
        }
        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($message);
    }
}

if (!function_exists('sanitize_rich_html')) {
    function sanitize_rich_html(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }
        $allowedTags = '<p><br><strong><b><em><i><u><h2><h3><h4><ul><ol><li><blockquote><a><span>';
        $clean = strip_tags($html, $allowedTags);
        // Remove manipuladores on* e protocolos javascript:/data:
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/href\s*=\s*([\'"])\s*(javascript|data|vbscript):/i', 'href=$1#', $clean) ?? $clean;
        return $clean;
    }
}

if (!function_exists('client_ip')) {
    function client_ip(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        return substr((string) $ip, 0, 45);
    }
}

if (!function_exists('format_date_br')) {
    function format_date_br(?string $datetime, bool $withTime = false): string
    {
        if (!$datetime) {
            return '—';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return '—';
        }
        return date($withTime ? 'd/m/Y H:i' : 'd/m/Y', $ts);
    }
}

if (!function_exists('capture_utm')) {
    function capture_utm(): void
    {
        $utmKeys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
        $existing = Session::get('_luxor_utm', []);
        if (!is_array($existing)) {
            $existing = [];
        }

        $changed = false;
        foreach ($utmKeys as $k) {
            if (isset($_GET[$k]) && is_string($_GET[$k]) && trim($_GET[$k]) !== '') {
                $existing[$k] = substr(trim($_GET[$k]), 0, 150);
                $changed = true;
            }
        }

        if (empty($existing['landing_page']) && !empty($_SERVER['REQUEST_URI'])) {
            $existing['landing_page'] = substr((string) $_SERVER['REQUEST_URI'], 0, 500);
            $changed = true;
        }
        if (empty($existing['referrer_url']) && !empty($_SERVER['HTTP_REFERER'])) {
            $ref = (string) $_SERVER['HTTP_REFERER'];
            $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
            if ($host === '' || !str_contains($ref, $host)) {
                $existing['referrer_url'] = substr($ref, 0, 500);
                $changed = true;
            }
        }

        if ($changed) {
            Session::set('_luxor_utm', $existing);
        }
    }
}

if (!function_exists('get_utm')) {
    function get_utm(): array
    {
        $utm = Session::get('_luxor_utm', []);
        return is_array($utm) ? $utm : [];
    }
}

if (!function_exists('purpose_label')) {
    function purpose_label(string $purpose): string
    {
        return match ($purpose) {
            'venda' => 'Venda',
            'locacao' => 'Locação',
            'venda_locacao' => 'Venda e Locação',
            default => ucfirst($purpose),
        };
    }
}

if (!function_exists('property_status_label')) {
    function property_status_label(string $status): string
    {
        return match ($status) {
            'disponivel' => 'Disponível',
            'reservado' => 'Reservado',
            'vendido' => 'Vendido',
            'alugado' => 'Alugado',
            default => ucfirst($status),
        };
    }
}

if (!function_exists('lead_source_label')) {
    function lead_source_label(string $source): string
    {
        return match ($source) {
            'site_contato' => 'Formulário de Contato',
            'imovel_detalhe' => 'Interesse em Imóvel',
            'captacao_proprietario' => 'Quero Vender Meu Imóvel',
            'avaliacao_imovel' => 'Avaliação de Imóvel',
            'whatsapp' => 'Botão WhatsApp',
            'cadastro_manual' => 'Cadastro Manual',
            'instagram' => 'Instagram',
            'google_ads' => 'Google Ads',
            'indicacao' => 'Indicação',
            default => ucfirst(str_replace('_', ' ', $source)),
        };
    }
}

if (!function_exists('lead_interest_label')) {
    function lead_interest_label(string $interest): string
    {
        return match ($interest) {
            'compra' => 'Compra de Imóvel',
            'locacao' => 'Locação de Imóvel',
            'vender_imovel' => 'Vender Meu Imóvel',
            'avaliacao' => 'Avaliação Patrimonial',
            'informacoes' => 'Informações Gerais',
            default => ucfirst(str_replace('_', ' ', $interest)),
        };
    }
}
