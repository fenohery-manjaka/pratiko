<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Liens de l'en-tête du site public.
 */
final class SiteNavigation
{
    /**
     * @return list<array{label: string, url: string, active: bool, iconOnMobile: bool}>
     */
    public static function main(): array
    {
        $items = [
            ['label' => 'Guides', 'route' => 'blog.index', 'pattern' => 'blog.*'],
            ['label' => 'Outils', 'route' => 'tools.index', 'pattern' => 'tools.*'],
            ['label' => 'À propos', 'route' => 'pages.about', 'pattern' => 'pages.about'],
            ['label' => 'Mon espace', 'route' => 'members.space', 'pattern' => 'members.*', 'iconOnMobile' => true],
        ];

        $links = [];

        foreach ($items as $item) {
            if (! Route::has($item['route'])) {
                continue;
            }

            $links[] = [
                'label' => $item['label'],
                'url' => route($item['route']),
                'active' => request()->routeIs($item['pattern']),
                'iconOnMobile' => $item['iconOnMobile'] ?? false,
            ];
        }

        return $links;
    }
}
