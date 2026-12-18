<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostIdeaStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostIdeaRequest;
use App\Models\PostIdea;
use App\Support\Options;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PostIdeaController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/ideas/Index', [
            'ideas' => PostIdea::query()->with(['tool:id,name', 'post:id,title'])
                ->orderByRaw("FIELD(status, 'writing', 'todo', 'done')")
                ->latest()
                ->get()
                ->map(fn (PostIdea $idea): array => [
                    'id' => $idea->id,
                    'question' => $idea->question,
                    'keyword' => $idea->keyword,
                    'tool_id' => $idea->tool_id,
                    'status' => $idea->status->value,
                    'post_id' => $idea->post_id,
                    'post' => $idea->post?->title,
                ]),
            'statuses' => Options::fromEnum(PostIdeaStatus::cases()),
            'tools' => Options::tools(),
        ]);
    }

    public function store(PostIdeaRequest $request): RedirectResponse
    {
        PostIdea::query()->create($request->validated());

        Toast::success('Idée ajoutée.');

        return back();
    }

    public function update(PostIdeaRequest $request, PostIdea $idea): RedirectResponse
    {
        $idea->update($request->validated());

        Toast::success('Idée enregistrée.');

        return back();
    }

    public function destroy(PostIdea $idea): RedirectResponse
    {
        $idea->delete();

        Toast::success('Idée supprimée.');

        return back();
    }
}
