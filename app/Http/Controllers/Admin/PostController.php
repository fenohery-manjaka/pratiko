<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Http\Resources\Admin\MediaResource;
use App\Models\Media;
use App\Models\Post;
use App\Services\PostPageRenderer;
use App\Services\PostPublisher;
use App\Support\Options;
use App\Support\Toast;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Post::class);
        $user = $request->user('web');
        $filters = $request->validate([
            'status' => ['nullable', 'in:draft,published'],
            'category' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $posts = Post::query()
            ->with(['category:id,name,slug', 'author:id,name'])
            ->when(! $user->isAdmin(), fn ($query) => $query->where('author_id', $user->id))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['category'] ?? null, fn ($query, int $category) => $query->where('category_id', $category))
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Post $post): array => [
                'id' => $post->id,
                'title' => $post->title,
                'status' => $post->status->value,
                'statusLabel' => $post->status->label(),
                'category' => $post->category->name,
                'author' => $post->author->name,
                'publishedAt' => $post->published_at?->toIso8601String(),
                'updatedAt' => $post->updated_at?->toIso8601String(),
                'url' => $post->isPublished() ? $post->url() : null,
                'canEdit' => $user->can('update', $post),
            ]);

        return Inertia::render('admin/posts/Index', [
            'posts' => $posts,
            'filters' => $filters,
            'categories' => Options::categories(),
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', Post::class);

        return $this->form(new Post([
            'type' => PostType::Article,
            'status' => PostStatus::Draft,
            'category_id' => $request->integer('category') ?: null,
            'tool_id' => $request->integer('tool') ?: null,
            'title' => (string) $request->string('title'),
        ]));
    }

    public function store(PostRequest $request, PostPublisher $publisher): RedirectResponse
    {
        $post = $publisher->save(new Post, $request->validated(), $request->user('web'));

        Toast::success('Article enregistré.');

        return to_route('admin.posts.edit', $post);
    }

    public function edit(Post $post): Response
    {
        Gate::authorize('update', $post);

        return $this->form($post);
    }

    public function update(PostRequest $request, Post $post, PostPublisher $publisher): RedirectResponse
    {
        $publisher->save($post, $request->validated(), $request->user('web'));

        Toast::success('Article enregistré.');

        return back();
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        if ($post->isPublished()) {
            Toast::error('Un article publié ne se supprime pas : son adresse finirait en erreur 404. Repasse-le en brouillon et crée une redirection, ou garde-le.');

            return back();
        }

        $post->delete();

        Toast::success('Article supprimé.');

        return to_route('admin.posts.index');
    }

    /**
     * Aperçu de l'article tel qu'il sera publié, hors index Google.
     */
    public function preview(Post $post, PostPageRenderer $renderer): View
    {
        Gate::authorize('view', $post);

        return $renderer->render($post, preview: true);
    }

    private function form(Post $post): Response
    {
        $post->loadMissing('cover');

        return Inertia::render('admin/posts/Form', [
            'post' => [
                'id' => $post->id,
                'type' => $post->type->value,
                'title' => $post->title ?? '',
                'slug' => $post->slug ?? '',
                'excerpt' => $post->excerpt ?? '',
                'body_html' => $post->body_html ?? '',
                'category_id' => $post->category_id,
                'tool_id' => $post->tool_id,
                'cover_media_id' => $post->cover_media_id,
                'status' => $post->status->value,
                'seo_title' => $post->seo_title ?? '',
                'seo_description' => $post->seo_description ?? '',
                'canonical_url' => $post->canonical_url ?? '',
                'noindex' => (bool) $post->noindex,
                'publishedAt' => $post->published_at?->toIso8601String(),
                'url' => $post->exists && $post->isPublished() ? $post->url() : null,
                'previewUrl' => $post->exists ? route('admin.posts.preview', $post) : null,
                'wasPublished' => $post->exists && $post->isPublished(),
            ],
            'canPublish' => request()->user()->can('publish', Post::class),
            'types' => Options::fromEnum(PostType::cases()),
            'categories' => Options::categories(),
            'tools' => Options::tools(),
            'media' => MediaResource::collection(Media::query()->latest()->limit(60)->get())->resolve(),
            'siteUrl' => url('/'),
        ]);
    }
}
