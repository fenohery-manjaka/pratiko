<?php

namespace App\Services;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cache des pages publiques pour les visiteurs anonymes.
 *
 * Le jeton des formulaires est remplacé par un repère avant la mise en cache,
 * puis par le jeton du visiteur à chaque lecture : une page en cache ne
 * transporte jamais la session d'un autre visiteur.
 */
class PageCache
{
    private const string VERSION_KEY = 'page-cache-version';

    private const string CSRF_PLACEHOLDER = '__PRATIKO_CSRF_TOKEN__';

    public function __construct(private CacheRepository $cache) {}

    public function isCacheable(Request $request): bool
    {
        if (! $request->isMethod('GET') || $request->user() !== null) {
            return false;
        }

        if ($request->hasSession() && $request->session()->get('_flash.old', []) !== []) {
            return false;
        }

        $queryKeys = array_diff(
            array_keys($request->query()),
            config('pratiko.page_cache_ignored_query_keys'),
        );

        return array_diff($queryKeys, config('pratiko.page_cache_query_keys')) === [];
    }

    public function get(Request $request): ?string
    {
        $content = $this->cache->get($this->key($request));

        if (! is_string($content)) {
            return null;
        }

        return str_replace(self::CSRF_PLACEHOLDER, $request->session()->token(), $content);
    }

    public function put(Request $request, Response $response): void
    {
        if ($response->getStatusCode() !== 200 || ! str_starts_with((string) $response->headers->get('Content-Type'), 'text/html')) {
            return;
        }

        $content = (string) $response->getContent();
        $token = $request->session()->token();

        if ($token !== '') {
            $content = str_replace($token, self::CSRF_PLACEHOLDER, $content);
        }

        $this->cache->put($this->key($request), $content, config('pratiko.page_cache_seconds'));
    }

    /**
     * Rend toutes les pages en cache périmées (à appeler à chaque publication).
     */
    public function flush(): void
    {
        $this->cache->forever(self::VERSION_KEY, $this->version() + 1);
    }

    private function key(Request $request): string
    {
        $query = array_intersect_key($request->query(), array_flip(config('pratiko.page_cache_query_keys')));

        if (array_key_exists('page', $query)) {
            $page = filter_var($query['page'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $query['page'] = $page === false ? 1 : $page;
        }

        if (($query['page'] ?? null) === 1) {
            unset($query['page']);
        }

        ksort($query);

        return sprintf('page-cache:%d:%s:%s:%s?%s', $this->version(), $this->buildId(), $request->getHost(), $request->path(), http_build_query($query));
    }

    /**
     * Empreinte du build Vite : un nouveau build change la clé, donc aucune page
     * en cache ne pointe vers des assets supprimés.
     */
    private function buildId(): string
    {
        return app(Vite::class)->manifestHash() ?? 'dev';
    }

    private function version(): int
    {
        return (int) $this->cache->get(self::VERSION_KEY, 1);
    }
}
