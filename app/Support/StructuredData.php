<?php

namespace App\Support;

use App\Services\SiteSettings;

/**
 * Données structurées schema.org (JSON-LD) communes à toutes les pages.
 */
final class StructuredData
{
    /**
     * @return array<string, mixed>
     */
    public static function graph(Seo $seo, SiteSettings $settings): array
    {
        $graph = [
            [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
                'name' => $settings->get('site_name'),
                'url' => url('/'),
                'logo' => asset('apple-touch-icon.png'),
            ],
            [
                '@type' => 'WebSite',
                '@id' => url('/').'#website',
                'name' => $settings->get('site_name'),
                'url' => url('/'),
                'inLanguage' => 'fr',
                'publisher' => ['@id' => url('/').'#organization'],
            ],
        ];

        if ($seo->breadcrumbs !== []) {
            $graph[] = self::breadcrumbList($seo->breadcrumbs);
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => [...$graph, ...$seo->schemas],
        ];
    }

    /**
     * @param  list<array{name: string, url: string}>  $breadcrumbs
     * @return array<string, mixed>
     */
    public static function breadcrumbList(array $breadcrumbs): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(
                fn (array $crumb, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ],
                $breadcrumbs,
                array_keys($breadcrumbs),
            ),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function toJson(array $data): string
    {
        return (string) json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
