<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\HtmlSanitizer;
use App\Services\RedirectManager;
use App\Support\Options;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/categories/Index', [
            'categories' => Category::query()->withCount('posts')->orderBy('position')->orderBy('name')->get()
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'position' => $category->position,
                    'postsCount' => $category->posts_count,
                    'url' => $category->url(),
                ]),
        ]);
    }

    public function create(): Response
    {
        return $this->form(new Category(['position' => Category::query()->max('position') + 1]));
    }

    public function store(CategoryRequest $request, HtmlSanitizer $sanitizer): RedirectResponse
    {
        Category::query()->create($this->data($request, $sanitizer));

        Toast::success('Catégorie créée.');

        return to_route('admin.categories.index');
    }

    public function edit(Category $category): Response
    {
        return $this->form($category);
    }

    /**
     * Un changement de slug redirige l'ancienne page et tous ses articles publiés.
     */
    public function update(CategoryRequest $request, Category $category, HtmlSanitizer $sanitizer, RedirectManager $redirects): RedirectResponse
    {
        DB::transaction(function () use ($request, $category, $sanitizer, $redirects): void {
            $oldSlug = $category->slug;
            $category->update($this->data($request, $sanitizer));

            if ($oldSlug === $category->slug) {
                return;
            }

            $redirects->record('/blog/'.$oldSlug, '/blog/'.$category->slug);

            $category->posts()->published()->get(['id', 'slug', 'category_id'])->each(
                fn ($post) => $redirects->record('/blog/'.$oldSlug.'/'.$post->slug, '/blog/'.$category->slug.'/'.$post->slug),
            );
        });

        Toast::success('Catégorie enregistrée.');

        return to_route('admin.categories.index');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->posts()->exists()) {
            Toast::error('Cette catégorie contient des articles : déplace-les avant de la supprimer.');

            return back();
        }

        $category->delete();

        Toast::success('Catégorie supprimée.');

        return to_route('admin.categories.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function data(CategoryRequest $request, HtmlSanitizer $sanitizer): array
    {
        $data = $request->validated();
        $data['intro_html'] = $sanitizer->clean($data['intro_html'] ?? '');

        return $data;
    }

    private function form(Category $category): Response
    {
        return Inertia::render('admin/categories/Form', [
            'category' => [
                'id' => $category->id,
                'name' => $category->name ?? '',
                'slug' => $category->slug ?? '',
                'intro_html' => $category->intro_html ?? '',
                'tool_id' => $category->tool_id,
                'position' => $category->position ?? 0,
                'seo_title' => $category->seo_title ?? '',
                'seo_description' => $category->seo_description ?? '',
            ],
            'tools' => Options::tools(),
        ]);
    }
}
