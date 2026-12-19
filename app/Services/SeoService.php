<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\SettingModel;

class SeoService
{
    public static function organizationSchema(): array
    {
        $s = SettingModel::allAssoc();
        $sameAs = array_values(array_filter([
            $s['social_instagram'] ?? '',
            $s['social_youtube'] ?? '',
            $s['social_linkedin'] ?? '',
            $s['social_facebook'] ?? '',
        ]));

        return [
            '@context' => 'https://schema.org',
            '@type' => 'RealEstateAgent',
            'name' => $s['company_name'] ?? 'LUXOR — Negócios Imobiliários',
            'legalName' => $s['company_legal_name'] ?? 'Luxor Empreendimentos Imobiliários',
            'url' => base_url('/'),
            'logo' => base_url('/assets/img/logo4.png'),
            'image' => base_url('/assets/img/hero-luxor.jpg'),
            'description' => $s['seo_site_description'] ?? '',
            'telephone' => $s['company_phone'] ?? '(27) 9.9696-8825',
            'email' => $s['company_email'] ?? 'contato@imoveisluxor.com.br',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $s['company_city'] ?? 'Vitória',
                'addressRegion' => $s['company_state'] ?? 'ES',
                'addressCountry' => 'BR',
            ],
            'areaServed' => ['Vitória', 'Vila Velha', 'Guarapari', 'Serra', 'Espírito Santo'],
            'sameAs' => $sameAs,
        ];
    }

    public static function websiteSchema(): array
    {
        $s = SettingModel::allAssoc();
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $s['company_name'] ?? 'LUXOR — Negócios Imobiliários',
            'url' => base_url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => base_url('/comprar') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    public static function breadcrumbSchema(array $items): array
    {
        $list = [];
        $pos = 1;
        foreach ($items as $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $item['label'],
            ];
            if (!empty($item['url'])) {
                $entry['item'] = str_starts_with($item['url'], 'http') ? $item['url'] : base_url($item['url']);
            }
            $list[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public static function propertySchema(array $property, array $images = []): array
    {
        $schemaType = $property['schema_type'] ?? 'Residence';
        if (!in_array($schemaType, ['Apartment', 'House', 'SingleFamilyResidence', 'Residence', 'Place'], true)) {
            $schemaType = 'Residence';
        }

        $imageUrls = [];
        foreach ($images as $img) {
            $path = $img['webp_path'] ?: $img['file_path'];
            $imageUrls[] = base_url($path);
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => [$schemaType, 'RealEstateListing'],
            'name' => $property['title'],
            'description' => trim(strip_tags((string) ($property['description'] ?? ''))),
            'url' => base_url('/imoveis/' . $property['slug']),
            'sku' => $property['internal_code'],
            'datePosted' => !empty($property['published_at']) ? date('c', strtotime((string) $property['published_at'])) : date('c'),
            'image' => $imageUrls ?: [base_url('/assets/img/hero-luxor.jpg')],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => trim((string) ($property['address'] ?? '')),
                'addressLocality' => (string) ($property['city_name'] ?? 'Vitória'),
                'addressRegion' => (string) ($property['uf'] ?? 'ES'),
                'postalCode' => (string) ($property['zipcode'] ?? ''),
                'addressCountry' => 'BR',
            ],
        ];

        if (!empty($property['latitude']) && !empty($property['longitude'])) {
            $data['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $property['latitude'],
                'longitude' => (float) $property['longitude'],
            ];
        }

        $area = !empty($property['built_area']) ? (float) $property['built_area'] : (float) ($property['land_area'] ?? 0);
        if ($area > 0) {
            $data['floorSize'] = [
                '@type' => 'QuantitativeValue',
                'value' => $area,
                'unitCode' => 'MTK',
            ];
        }

        if ((int) ($property['bedrooms'] ?? 0) > 0) {
            $data['numberOfRooms'] = (int) $property['bedrooms'];
            $data['numberOfBedrooms'] = (int) $property['bedrooms'];
        }
        if ((int) ($property['bathrooms'] ?? 0) > 0) {
            $data['numberOfBathroomsTotal'] = (int) $property['bathrooms'];
        }

        $price = (float) ($property['price'] ?? $property['rent_price'] ?? 0);
        if ($price > 0 && empty($property['price_on_request'])) {
            $availability = ($property['status'] ?? 'disponivel') === 'disponivel'
                ? 'https://schema.org/InStock'
                : 'https://schema.org/SoldOut';
            $data['offers'] = [
                '@type' => 'Offer',
                'price' => $price,
                'priceCurrency' => 'BRL',
                'availability' => $availability,
                'url' => base_url('/imoveis/' . $property['slug']),
            ];
        }

        return $data;
    }
}
