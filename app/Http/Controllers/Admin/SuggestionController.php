<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SuggestionRequest;
use App\Models\Post;
use App\Models\ToolSuggestion;
use App\Support\Options;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SuggestionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/suggestions/Index', [
            'suggestions' => ToolSuggestion::query()->with(['tool:id,name', 'targetTool:id,name', 'targetPost:id,title'])
                ->orderBy('tool_id')->orderBy('position')->orderBy('id')->get()
                ->map(fn (ToolSuggestion $suggestion): array => [
                    ...$suggestion->only(['id', 'tool_id', 'mechanism', 'phrase', 'target_tool_id', 'target_post_id', 'position', 'is_active', 'clicks']),
                    'tool' => $suggestion->tool->name,
                    'target' => $suggestion->targetTool->name ?? $suggestion->targetPost?->title,
                ]),
            'tools' => Options::tools(),
            'posts' => Post::query()->latest('id')->limit(200)->get(['id', 'title'])
                ->map(fn (Post $post): array => ['value' => $post->id, 'label' => $post->title]),
            'mechanisms' => Options::challengeValues('mechanism'),
        ]);
    }

    public function store(SuggestionRequest $request): RedirectResponse
    {
        ToolSuggestion::query()->create($request->validated());

        Toast::success('Suggestion ajoutée.');

        return back();
    }

    public function update(SuggestionRequest $request, ToolSuggestion $suggestion): RedirectResponse
    {
        $suggestion->update($request->validated());

        Toast::success('Suggestion enregistrée.');

        return back();
    }

    public function destroy(ToolSuggestion $suggestion): RedirectResponse
    {
        $suggestion->delete();

        Toast::success('Suggestion supprimée.');

        return back();
    }
}
