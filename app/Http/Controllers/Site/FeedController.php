<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\SiteSettings;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    /**
     * Flux RSS 2.0 des 20 derniers articles publiés.
     */
    public function __invoke(SiteSettings $settings): Response
    {
        $posts = Post::query()->published()->with(['category', 'author'])->latest('published_at')->limit(20)->get();

        return response()
            ->view('site.feed', ['posts' => $posts, 'settings' => $settings], 200)
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
