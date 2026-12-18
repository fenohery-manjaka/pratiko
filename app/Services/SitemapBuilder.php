<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tool;
use Carbon\CarbonInterface;

/**
 * Liste des URL publiques indexables, pour sitemap.xml.
 */
class SitemapBuilder
{
    /**
     * @return list<array{loc: string, lastmod: CarbonInterface|null}>
     */
    public function entries(): array
    {
        $entries = [
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('contact.create'), 'lastmod' => null],
        ];

        $pageRoutes = [
            Page::SLUG_ABOUT => 'pages.about',
            Page::SLUG_LEGAL => 'pages.legal',
            Page::SLUG_PRIVACY => 'pages.privacy',
        ];

        foreach (Page::query()->whereIn('slug', array_keys($pageRoutes))->get(['slug', 'updated_at']) as $page) {
            $entries[] = ['loc' => route($pageRoutes[$page->slug]), 'lastmod' => $page->updated_at];
        }

        $tools = Tool::query()->published()->orderBy('position')->get(['id', 'slug', 'updated_at']);

        if ($tools->isNotEmpty()) {
            $entries[] = ['loc' => route('tools.index'), 'lastmod' => $tools->max('updated_at')];
        }

        foreach ($tools as $tool) {
            $entries[] = ['loc' => route('tools.show', $tool), 'lastmod' => $tool->updated_at];
        }

        $posts = Post::query()->published()->where('noindex', false)->with('category:id,slug')->latest('published_at')
            ->get(['id', 'slug', 'category_id', 'canonical_url', 'published_at', 'updated_content_at', 'updated_at']);

        if ($posts->isNotEmpty()) {
            $entries[] = ['loc' => route('blog.index'), 'lastmod' => $posts->first()->published_at];
        }

        $categoryIds = $posts->pluck('category_id')->unique();

        foreach (Category::query()->whereIn('id', $categoryIds)->orderBy('position')->get(['id', 'slug', 'updated_at']) as $category) {
            $entries[] = ['loc' => $category->url(), 'lastmod' => $posts->where('category_id', $category->id)->max('published_at')];
        }

        foreach ($posts as $post) {
            if ($post->canonical_url !== null && $post->canonical_url !== $post->url()) {
                continue;
            }

            $entries[] = ['loc' => $post->url(), 'lastmod' => $post->contentDate()];
        }

        return $entries;
    }
}
