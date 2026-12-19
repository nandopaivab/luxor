<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CatalogModel;
use App\Models\PropertyModel;
use App\Models\SettingModel;
use App\Services\SeoService;

class PropertyController extends Controller
{
    public function buy(array $params = []): void
    {
        $this->renderListing('venda', 'Comprar Imóveis', 'Seleção de imóveis à venda com curadoria patrimonial Luxor.', '/comprar');
    }

    public function rent(array $params = []): void
    {
        if (SettingModel::get('enable_rentals', '1') !== '1') {
            $this->redirect('/comprar');
        }
        $this->renderListing('locacao', 'Alugar Imóveis', 'Imóveis selecionados disponíveis para locação.', '/alugar');
    }

    public function featured(array $params = []): void
    {
        $this->renderListing('', 'Imóveis em Destaque', 'Curadoria exclusiva de ativos imobiliários em destaque na Luxor.', '/destaques', true);
    }

    public function catalog(array $params = []): void
    {
        $this->renderListing((string) ($_GET['finalidade'] ?? ''), 'Catálogo de Imóveis', 'Explore todos os imóveis selecionados pela Luxor Negócios Imobiliários.', '/imoveis');
    }

    private function renderListing(string $forcedPurpose, string $heading, string $subheading, string $canonicalPath, bool $onlyFeatured = false): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'purpose' => $forcedPurpose !== '' ? $forcedPurpose : trim((string) ($_GET['finalidade'] ?? '')),
            'city_id' => (int) ($_GET['cidade'] ?? 0),
            'neighborhood_id' => (int) ($_GET['bairro'] ?? 0),
            'property_type_id' => (int) ($_GET['tipo'] ?? 0),
            'min_price' => trim((string) ($_GET['valor_min'] ?? '')),
            'max_price' => trim((string) ($_GET['valor_max'] ?? '')),
            'bedrooms' => (int) ($_GET['quartos'] ?? 0),
            'features' => isset($_GET['caracteristicas']) && is_array($_GET['caracteristicas']) ? $_GET['caracteristicas'] : [],
            'sort' => trim((string) ($_GET['ordenar'] ?? 'featured')),
            'featured' => $onlyFeatured,
        ];

        $page = max(1, (int) ($_GET['pagina'] ?? 1));
        $result = PropertyModel::search($filters, $page, 9, true);

        $cities = CatalogModel::cities();
        $neighborhoods = CatalogModel::neighborhoods($filters['city_id'] > 0 ? $filters['city_id'] : null);
        $propertyTypes = CatalogModel::propertyTypes();
        $features = CatalogModel::propertyFeatures();

        $breadcrumbs = [
            ['label' => 'Início', 'url' => '/'],
            ['label' => $heading, 'url' => $canonicalPath],
        ];

        $this->render('site/properties', [
            'heading' => $heading,
            'subheading' => $subheading,
            'forcedPurpose' => $forcedPurpose,
            'filters' => $filters,
            'result' => $result,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'propertyTypes' => $propertyTypes,
            'features' => $features,
            'breadcrumbs' => $breadcrumbs,
            'canonicalPath' => $canonicalPath,
            'seo' => [
                'title' => "{$heading} | LUXOR — Negócios Imobiliários",
                'description' => $subheading,
                'canonical' => base_url($canonicalPath),
                'schemas' => [SeoService::breadcrumbSchema($breadcrumbs)],
            ],
        ]);
    }

    public function show(array $params = []): void
    {
        $slug = (string) ($params['slug'] ?? '');
        $property = PropertyModel::findBySlug($slug, true);
        if (!$property) {
            $this->abort404('O imóvel procurado não está mais disponível ou teve seu endereço alterado.');
        }

        PropertyModel::incrementViews((int) $property['id']);
        $related = PropertyModel::related($property, 3);

        $purposePath = ($property['purpose'] === 'locacao') ? '/alugar' : '/comprar';
        $purposeName = ($property['purpose'] === 'locacao') ? 'Alugar Imóveis' : 'Comprar Imóveis';

        $breadcrumbs = [
            ['label' => 'Início', 'url' => '/'],
            ['label' => $purposeName, 'url' => $purposePath],
            ['label' => $property['city_name'], 'url' => $purposePath . '?cidade=' . $property['city_id']],
            ['label' => $property['title'], 'url' => '/imoveis/' . $property['slug']],
        ];

        $primaryImg = '/assets/img/hero-luxor.jpg';
        if (!empty($property['images'][0])) {
            $primaryImg = $property['images'][0]['webp_path'] ?: $property['images'][0]['file_path'];
        }

        $metaTitle = $property['meta_title'] ?: ($property['title'] . ' — ' . ($property['neighborhood_name'] ? $property['neighborhood_name'] . ', ' : '') . $property['city_name'] . ' | LUXOR');
        $metaDesc = $property['meta_description'] ?: mb_substr(trim(strip_tags((string) $property['description'])), 0, 158);

        $this->render('site/property_detail', [
            'property' => $property,
            'related' => $related,
            'breadcrumbs' => $breadcrumbs,
            'seo' => [
                'title' => $metaTitle,
                'description' => $metaDesc,
                'canonical' => $property['canonical_url'] ?: base_url('/imoveis/' . $property['slug']),
                'og_title' => $property['og_title'] ?: $metaTitle,
                'og_description' => $property['og_description'] ?: $metaDesc,
                'og_image' => base_url($property['og_image'] ?: $primaryImg),
                'og_type' => 'article',
                'robots' => $property['robots'] ?: 'index, follow',
                'schemas' => [
                    SeoService::propertySchema($property, $property['images']),
                    SeoService::breadcrumbSchema($breadcrumbs),
                ],
            ],
        ]);
    }

    public function neighborhoodsApi(array $params = []): void
    {
        $cityId = (int) ($_GET['city_id'] ?? 0);
        $list = $cityId > 0 ? CatalogModel::neighborhoods($cityId) : CatalogModel::neighborhoods();
        $this->json(['ok' => true, 'data' => $list]);
    }
}
