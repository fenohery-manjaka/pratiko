<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Affiche une page fixe ; le slug vient de la route, jamais du visiteur.
     */
    public function __invoke(string $slug): View
    {
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        return view('site.page', [
            'page' => $page,
            'seo' => new Seo(
                title: $page->seo_title ?: $page->title,
                description: $page->seo_description ?: Str::limit(strip_tags($page->body_html), 160),
                breadcrumbs: [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => $page->title, 'url' => url()->current()],
                ],
            ),
        ]);
    }
}
