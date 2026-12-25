<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediaStoreRequest;
use App\Http\Resources\Admin\MediaResource;
use App\Models\Media;
use App\Services\MediaLibrary;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MediaController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Media::class);

        return Inertia::render('admin/media/Index', [
            'media' => Media::query()->latest()->paginate(40)->through(fn (Media $media): array => (new MediaResource($media))->resolve()),
        ]);
    }

    public function store(MediaStoreRequest $request, MediaLibrary $library): RedirectResponse
    {
        $media = $library->store($request->file('file'), $request->string('alt')->toString(), $request->user('web'));

        Toast::success('Image ajoutée.');
        Inertia::flash('uploadedMediaId', $media->id);

        return back();
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        Gate::authorize('update', $media);
        $media->update($request->validate(['alt' => ['required', 'string', 'max:255']], [], ['alt' => 'texte alternatif']));

        Toast::success('Texte alternatif enregistré.');

        return back();
    }

    public function destroy(Media $media, MediaLibrary $library): RedirectResponse
    {
        Gate::authorize('delete', $media);
        $library->delete($media);

        Toast::success('Image supprimée.');

        return back();
    }
}
