<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tool;
use App\Services\SiteSettings;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(SiteSettings $settings): View
    {
        return view('site.home', [
            'latestPosts' => Post::query()->published()->with(['category', 'cover'])->latest('published_at')->limit(6)->get(),
            'tools' => Tool::query()->published()->orderBy('position')->orderBy('name')->get(),
            'seo' => new Seo(
                title: $settings->get('site_name'),
                description: $settings->get('site_description'),
            ),
        ]);
    }
}
