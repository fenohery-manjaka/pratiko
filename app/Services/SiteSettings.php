<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

/**
 * Réglages du site : valeurs de la table `settings`, sinon valeurs par
 * défaut de `config/pratiko.php`. Une seule source pour tout le site.
 */
class SiteSettings
{
    private const string CACHE_KEY = 'site-settings';

    /** @var array<string, mixed>|null */
    private ?array $resolved = null;

    public function __construct(private CacheRepository $cache) {}

    public function get(string $key): mixed
    {
        return $this->all()[$key] ?? null;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        if ($this->resolved !== null) {
            return $this->resolved;
        }

        /** @var array<string, mixed> $stored */
        $stored = $this->cache->rememberForever(
            self::CACHE_KEY,
            fn (): array => Setting::query()->pluck('value', 'key')->all(),
        );

        return $this->resolved = array_merge(config('pratiko.settings'), $stored);
    }

    /**
     * Enregistre des réglages connus ; une clé absente des valeurs par défaut est ignorée.
     *
     * @param  array<string, mixed>  $values
     */
    public function save(array $values): void
    {
        $knownKeys = array_keys(config('pratiko.settings'));

        foreach ($values as $key => $value) {
            if (! in_array($key, $knownKeys, true)) {
                continue;
            }

            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->cache->forget(self::CACHE_KEY);
        $this->resolved = null;
    }
}
