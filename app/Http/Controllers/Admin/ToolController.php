<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ToolRequest;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Services\HtmlSanitizer;
use App\Services\RedirectManager;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ToolController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/tools/Index', [
            'tools' => Tool::query()
                ->withSum(['usages as calculations30d' => fn ($query) => $query->where('day', '>=', today()->subDays(29))], 'count')
                ->orderBy('position')->orderBy('name')->get()
                ->map(fn (Tool $tool): array => [
                    'id' => $tool->id,
                    'name' => $tool->name,
                    'slug' => $tool->slug,
                    'isPublished' => $tool->isPublished(),
                    'calculations30d' => (int) $tool->getAttribute('calculations30d'),
                    'url' => route('tools.show', $tool),
                ]),
        ]);
    }

    public function create(): Response
    {
        return $this->form(new Tool(['position' => Tool::query()->max('position') + 1]));
    }

    public function store(ToolRequest $request, HtmlSanitizer $sanitizer): RedirectResponse
    {
        $tool = DB::transaction(function () use ($request, $sanitizer): Tool {
            $tool = new Tool;
            $this->save($tool, $request, $sanitizer);

            return $tool;
        });

        Toast::success('Outil créé.');

        return to_route('admin.tools.edit', $tool);
    }

    public function edit(Tool $tool): Response
    {
        return $this->form($tool);
    }

    public function update(ToolRequest $request, Tool $tool, HtmlSanitizer $sanitizer, RedirectManager $redirects): RedirectResponse
    {
        DB::transaction(function () use ($request, $tool, $sanitizer, $redirects): void {
            $wasPublished = $tool->isPublished();
            $oldSlug = $tool->slug;

            $this->save($tool, $request, $sanitizer);

            if ($wasPublished && $oldSlug !== $tool->slug) {
                $redirects->record('/outils/'.$oldSlug, '/outils/'.$tool->slug);
            }
        });

        Toast::success('Outil enregistré.');

        return back();
    }

    public function destroy(Tool $tool): RedirectResponse
    {
        if ($tool->isPublished()) {
            Toast::error('Dépublie l\'outil avant de le supprimer : son adresse est peut-être déjà indexée.');

            return back();
        }

        $tool->delete();

        Toast::success('Outil supprimé.');

        return to_route('admin.tools.index');
    }

    private function save(Tool $tool, ToolRequest $request, HtmlSanitizer $sanitizer): void
    {
        $data = $request->safe()->except('faqs');
        $data['intro_html'] = $sanitizer->clean($data['intro_html'] ?? '');
        $data['howto_html'] = $sanitizer->clean($data['howto_html'] ?? '');

        $tool->fill($data);

        if ($tool->is_published && $tool->published_at === null) {
            $tool->published_at = now();
        }

        $tool->save();

        $tool->faqs()->delete();

        foreach (array_values($request->validated('faqs', [])) as $position => $faq) {
            $tool->faqs()->create([
                'question' => $faq['question'],
                'answer_html' => $sanitizer->clean($faq['answer_html']),
                'position' => $position,
            ]);
        }
    }

    private function form(Tool $tool): Response
    {
        return Inertia::render('admin/tools/Form', [
            'tool' => [
                'id' => $tool->id,
                'name' => $tool->name ?? '',
                'slug' => $tool->slug ?? '',
                'component_key' => $tool->component_key ?? array_key_first(config('pratiko.tool_components')),
                'summary' => $tool->summary ?? '',
                'intro_html' => $tool->intro_html ?? '',
                'howto_html' => $tool->howto_html ?? '',
                'is_published' => (bool) $tool->is_published,
                'position' => $tool->position ?? 0,
                'seo_title' => $tool->seo_title ?? '',
                'seo_description' => $tool->seo_description ?? '',
                'faqs' => $tool->exists
                    ? $tool->faqs->map(fn (ToolFaq $faq): array => ['question' => $faq->question, 'answer_html' => $faq->answer_html])->all()
                    : [],
                'url' => $tool->exists ? route('tools.show', $tool) : null,
                'wasPublished' => $tool->exists && $tool->isPublished(),
            ],
            'components' => $this->componentOptions(),
        ]);
    }

    /**
     * Composants Vue déclarés dans config/pratiko.php, pour la liste déroulante.
     *
     * @return list<array{value: string, label: string}>
     */
    private function componentOptions(): array
    {
        /** @var array<string, array{label: string, entry: string}> $components */
        $components = config('pratiko.tool_components');
        $options = [];

        foreach ($components as $key => $component) {
            $options[] = ['value' => $key, 'label' => $component['label']];
        }

        return $options;
    }
}
