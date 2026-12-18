<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RedirectRequest;
use App\Models\Redirect;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class RedirectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/redirects/Index', [
            'redirects' => Redirect::query()->latest()->paginate(50)->through(fn (Redirect $redirect): array => [
                'id' => $redirect->id,
                'from_path' => $redirect->from_path,
                'to_path' => $redirect->to_path,
                'hits' => $redirect->hits,
                'lastHitAt' => $redirect->last_hit_at?->toIso8601String(),
            ]),
        ]);
    }

    public function store(RedirectRequest $request): RedirectResponse
    {
        Redirect::query()->create($request->validated());

        Toast::success('Redirection ajoutée.');

        return back();
    }

    public function update(RedirectRequest $request, Redirect $redirect): RedirectResponse
    {
        $redirect->update($request->validated());

        Toast::success('Redirection enregistrée.');

        return back();
    }

    public function destroy(Redirect $redirect): RedirectResponse
    {
        $redirect->delete();

        Toast::success('Redirection supprimée.');

        return back();
    }
}
