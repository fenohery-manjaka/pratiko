<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tool;
use App\Services\SiteSettings;
use App\Support\Seo;
use App\Support\ToolSchema;
use Illuminate\Contracts\View\View;

class ToolController extends Controller
{
    public function index(): View
    {
        return view('site.tools.index', [
            'tools' => Tool::query()->published()->orderBy('position')->orderBy('name')->get(),
            'seo' => new Seo(
                title: 'Calculateurs gratuits pour ton chantier',
                description: 'Tous les calculateurs gratuits du site : résultat immédiat, dessin et export PDF, sans inscription, pensés pour le téléphone.',
                breadcrumbs: [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => 'Outils', 'url' => route('tools.index')],
                ],
            ),
        ]);
    }

    public function show(Tool $tool, SiteSettings $settings): View
    {
        abort_unless($tool->isPublished(), 404);

        $tool->load('faqs');

        return view('site.tools.show', [
            'tool' => $tool,
            'seo' => new Seo(
                title: $tool->seo_title ?: $tool->name,
                description: $tool->seo_description ?: (string) $tool->summary,
                canonical: route('tools.show', $tool),
                breadcrumbs: [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => 'Outils', 'url' => route('tools.index')],
                    ['name' => $tool->name, 'url' => route('tools.show', $tool)],
                ],
                schemas: ToolSchema::for($tool),
            ),
            'siteName' => $settings->get('site_name'),
            'relatedPosts' => Post::query()->published()->where('tool_id', $tool->id)->with('category')->latest('published_at')->limit(5)->get(),
        ]);
    }
}
