<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Services\PostPageRenderer;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public const int PER_PAGE = 12;

    public function index(Request $request): View
    {
        $posts = Post::query()->published()->with(['category', 'cover'])->latest('published_at')->paginate(self::PER_PAGE);
        $page = $posts->currentPage();

        abort_if($page > 1 && $posts->isEmpty(), 404);

        return view('site.blog.index', [
            'posts' => $posts,
            'categories' => Category::query()->whereHas('posts', fn ($query) => $query->published())->orderBy('position')->get(),
            'seo' => new Seo(
                title: $page > 1 ? "Guides pratiques, page {$page}" : 'Guides pratiques et exemples chiffrés',
                description: 'Tous les guides de pratiko : des réponses claires, des exemples chiffrés et les outils gratuits pour passer à l\'action.',
                canonical: $page > 1 ? route('blog.index', ['page' => $page]) : route('blog.index'),
                breadcrumbs: [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => 'Guides', 'url' => route('blog.index')],
                ],
            ),
        ]);
    }

    public function category(Category $category): View
    {
        $posts = Post::query()->published()->whereBelongsTo($category)->with(['category', 'cover'])->latest('published_at')->paginate(self::PER_PAGE);
        $page = $posts->currentPage();

        abort_if($page > 1 && $posts->isEmpty(), 404);
        $category->loadMissing('tool');

        return view('site.blog.category', [
            'category' => $category,
            'posts' => $posts,
            'tool' => $category->tool?->isPublished() ? $category->tool : null,
            'seo' => new Seo(
                title: ($category->seo_title ?: $category->name).($page > 1 ? ", page {$page}" : ''),
                description: $category->seo_description ?: strip_tags((string) $category->intro_html),
                canonical: $page > 1 ? route('blog.category', [$category, 'page' => $page]) : route('blog.category', $category),
                breadcrumbs: [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => 'Guides', 'url' => route('blog.index')],
                    ['name' => $category->name, 'url' => route('blog.category', $category)],
                ],
                schemas: [[
                    '@type' => 'CollectionPage',
                    'name' => $category->name,
                    'url' => route('blog.category', $category),
                    'inLanguage' => 'fr',
                    'isPartOf' => ['@id' => url('/').'#website'],
                ]],
            ),
        ]);
    }

    public function show(Category $category, string $slug, PostPageRenderer $renderer): View
    {
        $post = Post::query()->published()->whereBelongsTo($category)->where('slug', $slug)->firstOrFail();
        $post->setRelation('category', $category);

        return $renderer->render($post);
    }
}
