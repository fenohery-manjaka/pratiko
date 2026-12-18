<?php

namespace App\Http\Middleware;

use App\Services\PageCache;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CachePublicPage
{
    public function __construct(private PageCache $pageCache) {}

    /**
     * Sert la page depuis le cache pour un visiteur anonyme, sinon la met en cache.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->pageCache->isCacheable($request)) {
            return $next($request);
        }

        $cached = $this->pageCache->get($request);

        if ($cached !== null) {
            return response($cached, 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'X-Page-Cache' => 'hit',
            ]);
        }

        $response = $next($request);
        $this->pageCache->put($request, $response);
        $response->headers->set('X-Page-Cache', 'miss');

        return $response;
    }
}
