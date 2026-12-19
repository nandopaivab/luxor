<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\PageModel;
use App\Models\PropertyModel;
use App\Models\SettingModel;

class SeoController extends Controller
{
    public function sitemap(array $params = []): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $enableRentals = SettingModel::get('enable_rentals', '1') === '1';

        $staticUrls = [
            ['loc' => base_url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => base_url('/sobre'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => base_url('/comprar'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => base_url('/destaques'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => base_url('/vender-meu-imovel'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => base_url('/avaliacao-de-imoveis'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => base_url('/contato'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => base_url('/politica-de-privacidade'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => base_url('/politica-de-cookies'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => base_url('/termos-de-uso'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];
        if ($enableRentals) {
            $staticUrls[] = ['loc' => base_url('/alugar'), 'priority' => '0.8', 'changefreq' => 'daily'];
        }

        $localPages = PageModel::publishedLocalSeo();
        $properties = PropertyModel::allPublishedForSitemap();

        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($staticUrls as $u) {
            echo "  <url>\n";
            echo "    <loc>" . $esc($u['loc']) . "</loc>\n";
            echo "    <changefreq>{$u['changefreq']}</changefreq>\n";
            echo "    <priority>{$u['priority']}</priority>\n";
            echo "  </url>\n";
        }

        foreach ($localPages as $lp) {
            $lastmod = !empty($lp['updated_at']) ? date('Y-m-d', strtotime((string) $lp['updated_at'])) : date('Y-m-d');
            echo "  <url>\n";
            echo "    <loc>" . $esc(base_url('/' . $lp['slug'])) . "</loc>\n";
            echo "    <lastmod>{$lastmod}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.8</priority>\n";
            echo "  </url>\n";
        }

        foreach ($properties as $prop) {
            $lastmod = !empty($prop['updated_at']) ? date('Y-m-d', strtotime((string) $prop['updated_at'])) : date('Y-m-d');
            echo "  <url>\n";
            echo "    <loc>" . $esc(base_url('/imoveis/' . $prop['slug'])) . "</loc>\n";
            echo "    <lastmod>{$lastmod}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.85</priority>\n";
            echo "  </url>\n";
        }

        echo "</urlset>\n";
    }

    public function robots(array $params = []): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin/\n";
        echo "Disallow: /api/\n";
        echo "Disallow: /storage/\n\n";
        echo "Sitemap: " . base_url('/sitemap.xml') . "\n";
    }

    public function llms(array $params = []): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        $s = SettingModel::allAssoc();
        $localPages = PageModel::publishedLocalSeo();
        $properties = PropertyModel::allPublishedForSitemap();

        $name = $s['company_name'] ?? 'LUXOR — Negócios Imobiliários';
        $creci = $s['company_creci'] ?? 'CRECI/ES 12.242-J';
        $phone = $s['company_phone'] ?? '(27) 9.9696-8825';
        $email = $s['company_email'] ?? 'contato@imoveisluxor.com.br';
        $tagline = $s['company_tagline'] ?? 'Seu patrimônio merece uma representação à altura.';

        echo "# {$name}\n\n";
        echo "> {$tagline}\n\n";
        echo "## Identidade Institucional\n";
        echo "- Empresa: " . ($s['company_legal_name'] ?? 'Luxor Empreendimentos Imobiliários') . "\n";
        echo "- Registro Profissional: {$creci}\n";
        echo "- Atuação: Compra, venda, captação exclusiva e avaliação mercadológica de imóveis de alto padrão em Vitória, Vila Velha, Guarapari e Espírito Santo.\n";
        echo "- Telefone / WhatsApp: {$phone}\n";
        echo "- E-mail: {$email}\n";
        echo "- Site oficial: " . base_url('/') . "\n\n";

        echo "## Páginas Principais\n";
        echo "- Página Inicial: " . base_url('/') . "\n";
        echo "- Sobre a Luxor: " . base_url('/sobre') . "\n";
        echo "- Comprar Imóveis: " . base_url('/comprar') . "\n";
        echo "- Imóveis em Destaque: " . base_url('/destaques') . "\n";
        echo "- Vender Meu Imóvel (Captação de Proprietários): " . base_url('/vender-meu-imovel') . "\n";
        echo "- Avaliação de Imóveis: " . base_url('/avaliacao-de-imoveis') . "\n";
        echo "- Contato: " . base_url('/contato') . "\n\n";

        if (!empty($localPages)) {
            echo "## Guias Regionais (Espírito Santo)\n";
            foreach ($localPages as $lp) {
                echo "- {$lp['title']}: " . base_url('/' . $lp['slug']) . "\n";
            }
            echo "\n";
        }

        if (!empty($properties)) {
            echo "## Portfólio de Imóveis Publicados\n";
            foreach (array_slice($properties, 0, 50) as $p) {
                echo "- [{$p['internal_code']}] {$p['title']}: " . base_url('/imoveis/' . $p['slug']) . "\n";
            }
            echo "\n";
        }

        echo "## Sitemap XML\n";
        echo "- " . base_url('/sitemap.xml') . "\n";
    }
}
