<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Services\HtmlSanitizer;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    /**
     * Pages fixes : leur adresse est définie par les routes, seul le contenu change.
     */
    public function index(): Response
    {
        return Inertia::render('admin/pages/Index', [
            'pages' => Page::query()->orderBy('title')->get()->map(fn (Page $page): array => [
                'id' => $page->id,
                'title' => $page->title,
                'url' => url($page->slug),
                'updatedAt' => $page->updated_at?->toIso8601String(),
            ]),
        ]);
    }

    public function edit(Page $page): Response
    {
        return Inertia::render('admin/pages/Form', [
            'page' => [
                'id' => $page->id,
                'title' => $page->title,
                'body_html' => $page->body_html,
                'seo_title' => $page->seo_title ?? '',
                'seo_description' => $page->seo_description ?? '',
                'url' => url($page->slug),
            ],
        ]);
    }

    public function update(PageRequest $request, Page $page, HtmlSanitizer $sanitizer): RedirectResponse
    {
        $data = $request->validated();
        $data['body_html'] = $sanitizer->clean($data['body_html']);
        $page->update($data);

        Toast::success('Page enregistrée.');

        return back();
    }
}
