<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CatalogModel;
use App\Models\PageModel;
use App\Models\PropertyModel;
use App\Models\SettingModel;
use App\Models\UserModel;
use App\Services\SeoService;

class SiteController extends Controller
{
    public function home(array $params = []): void
    {
        $settings = SettingModel::allAssoc();
        $featuredProperties = PropertyModel::featured(6);
        $cities = CatalogModel::cities();
        $propertyTypes = CatalogModel::propertyTypes();
        $localPages = PageModel::publishedLocalSeo();
        $brokers = UserModel::brokers();

        $this->render('site/home', [
            'featuredProperties' => $featuredProperties,
            'cities' => $cities,
            'propertyTypes' => $propertyTypes,
            'localPages' => $localPages,
            'brokers' => $brokers,
            'seo' => [
                'title' => $settings['seo_site_title'] ?? 'LUXOR — Negócios Imobiliários | Imóveis de Alto Padrão',
                'description' => $settings['seo_site_description'] ?? '',
                'canonical' => base_url('/'),
                'og_image' => base_url('/assets/img/hero-luxor.jpg'),
                'schemas' => [
                    SeoService::organizationSchema(),
                    SeoService::websiteSchema(),
                ],
            ],
        ]);
    }

    public function about(array $params = []): void
    {
        $page = PageModel::findBySlug('sobre');
        $brokers = UserModel::brokers();
        $breadcrumbs = [
            ['label' => 'Início', 'url' => '/'],
            ['label' => 'Sobre a Luxor', 'url' => '/sobre'],
        ];

        $this->render('site/about', [
            'page' => $page,
            'brokers' => $brokers,
            'breadcrumbs' => $breadcrumbs,
            'seo' => [
                'title' => $page['meta_title'] ?? 'Sobre a LUXOR — Negócios Imobiliários',
                'description' => $page['meta_description'] ?? ($page['subtitle'] ?? ''),
                'canonical' => base_url('/sobre'),
                'og_image' => base_url($page['hero_image'] ?? '/assets/img/owner-capture.jpg'),
                'schemas' => [
                    SeoService::organizationSchema(),
                    SeoService::breadcrumbSchema($breadcrumbs),
                ],
            ],
        ]);
    }

    public function sellProperty(array $params = []): void
    {
        $cities = CatalogModel::cities();
        $propertyTypes = CatalogModel::propertyTypes();
        $breadcrumbs = [
            ['label' => 'Início', 'url' => '/'],
            ['label' => 'Vender Meu Imóvel', 'url' => '/vender-meu-imovel'],
        ];

        $this->render('site/sell', [
            'cities' => $cities,
            'propertyTypes' => $propertyTypes,
            'breadcrumbs' => $breadcrumbs,
            'seo' => [
                'title' => 'Quer Vender Seu Imóvel? Estratégia Profissional | LUXOR',
                'description' => 'Seu imóvel merece uma estratégia de venda profissional. Cadastre seu imóvel na Luxor Negócios Imobiliários com avaliação criteriosa e representação patrimonial.',
                'canonical' => base_url('/vender-meu-imovel'),
                'og_image' => base_url('/assets/img/owner-capture.jpg'),
                'schemas' => [
                    SeoService::organizationSchema(),
                    SeoService::breadcrumbSchema($breadcrumbs),
                ],
            ],
        ]);
    }

    public function appraisal(array $params = []): void
    {
        $cities = CatalogModel::cities();
        $propertyTypes = CatalogModel::propertyTypes();
        $breadcrumbs = [
            ['label' => 'Início', 'url' => '/'],
            ['label' => 'Avaliação de Imóveis', 'url' => '/avaliacao-de-imoveis'],
        ];

        $this->render('site/appraisal', [
            'cities' => $cities,
            'propertyTypes' => $propertyTypes,
            'breadcrumbs' => $breadcrumbs,
            'seo' => [
                'title' => 'Avaliação de Imóveis em Vitória e Espírito Santo | LUXOR',
                'description' => 'Avaliação mercadológica profissional de imóveis de alto padrão em Vitória, Vila Velha e Guarapari. Precificação estratégica e confidencialidade.',
                'canonical' => base_url('/avaliacao-de-imoveis'),
                'og_image' => base_url('/assets/img/owner-capture.jpg'),
                'schemas' => [
                    SeoService::organizationSchema(),
                    SeoService::breadcrumbSchema($breadcrumbs),
                ],
            ],
        ]);
    }

    public function contact(array $params = []): void
    {
        $breadcrumbs = [
            ['label' => 'Início', 'url' => '/'],
            ['label' => 'Contato', 'url' => '/contato'],
        ];

        $this->render('site/contact', [
            'breadcrumbs' => $breadcrumbs,
            'seo' => [
                'title' => 'Contato | LUXOR — Negócios Imobiliários',
                'description' => 'Fale com a equipe da Luxor Negócios Imobiliários em Vitória/ES. Atendimento consultivo por formulário, telefone ou WhatsApp.',
                'canonical' => base_url('/contato'),
                'schemas' => [
                    SeoService::organizationSchema(),
                    SeoService::breadcrumbSchema($breadcrumbs),
                ],
            ],
        ]);
    }

    public function legal(array $params = []): void
    {
        $slug = (string) ($params['slug'] ?? '');
        $page = PageModel::findBySlug($slug);
        if (!$page) {
            $this->abort404();
        }
        $breadcrumbs = [
            ['label' => 'Início', 'url' => '/'],
            ['label' => $page['title'], 'url' => '/' . $page['slug']],
        ];

        $this->render('site/legal', [
            'page' => $page,
            'breadcrumbs' => $breadcrumbs,
            'seo' => [
                'title' => $page['meta_title'] ?? ($page['title'] . ' | LUXOR Negócios Imobiliários'),
                'description' => $page['meta_description'] ?? ($page['subtitle'] ?? ''),
                'canonical' => base_url('/' . $page['slug']),
                'robots' => $page['robots'] ?? 'index, follow',
                'schemas' => [SeoService::breadcrumbSchema($breadcrumbs)],
            ],
        ]);
    }

    public function localSeoPage(array $params = []): void
    {
        $slug = (string) ($params['slug'] ?? '');
        $page = PageModel::findBySlug($slug);
        if (!$page) {
            $this->abort404();
        }

        $filters = ['status' => 'disponivel'];
        if (!empty($page['city_filter'])) {
            $filters['city_name'] = $page['city_filter'];
        }
        if (!empty($page['neighborhood_filter'])) {
            $filters['neighborhood_name'] = $page['neighborhood_filter'];
        }
        if (!empty($page['purpose_filter'])) {
            $filters['purpose'] = $page['purpose_filter'];
        }
        if (!empty($page['type_filter'])) {
            $filters['type_slug'] = $page['type_filter'];
        }

        $result = PropertyModel::search($filters, 1, 9, true);
        // Se não houver imóveis exatamente no bairro, exibe opções da cidade ou destaques
        $fallbackShown = false;
        if (empty($result['items']) && !empty($page['city_filter'])) {
            $result = PropertyModel::search(['city_name' => $page['city_filter'], 'status' => 'disponivel'], 1, 6, true);
            $fallbackShown = true;
        }
        if (empty($result['items'])) {
            $result = ['items' => PropertyModel::featured(6), 'total' => 6];
            $fallbackShown = true;
        }

        $otherLocalPages = PageModel::publishedLocalSeo();
        $breadcrumbs = [
            ['label' => 'Início', 'url' => '/'],
            ['label' => 'Imóveis', 'url' => '/comprar'],
            ['label' => $page['title'], 'url' => '/' . $page['slug']],
        ];

        $this->render('site/local_seo', [
            'page' => $page,
            'properties' => $result['items'],
            'fallbackShown' => $fallbackShown,
            'otherLocalPages' => $otherLocalPages,
            'breadcrumbs' => $breadcrumbs,
            'seo' => [
                'title' => $page['meta_title'] ?? ($page['title'] . ' | LUXOR Negócios Imobiliários'),
                'description' => $page['meta_description'] ?? ($page['subtitle'] ?? ''),
                'canonical' => $page['canonical_url'] ?: base_url('/' . $page['slug']),
                'og_image' => base_url($page['og_image'] ?: ($page['hero_image'] ?: '/assets/img/hero-luxor.jpg')),
                'robots' => $page['robots'] ?? 'index, follow',
                'schemas' => [
                    SeoService::organizationSchema(),
                    SeoService::breadcrumbSchema($breadcrumbs),
                ],
            ],
        ]);
    }
}
