<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\SitemapBuilder;
use App\Services\SiteSettings;
use Illuminate\Http\Response;

class SeoFilesController extends Controller
{
    public function sitemap(SitemapBuilder $sitemap): Response
    {
        return response()
            ->view('site.sitemap', ['entries' => $sitemap->entries()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * Fichier ads.txt d'AdSense, réglé dans le CMS ; 404 tant qu'il est vide.
     */
    public function adsTxt(SiteSettings $settings): Response
    {
        $content = trim((string) $settings->get('ads_txt'));

        abort_if($content === '', 404);

        return response($content."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /settings',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
