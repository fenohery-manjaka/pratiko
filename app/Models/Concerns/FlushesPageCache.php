<?php

namespace App\Models\Concerns;

use App\Services\PageCache;
use Illuminate\Support\Facades\DB;

/**
 * Vide le cache des pages publiques quand un contenu affiché change.
 */
trait FlushesPageCache
{
    public static function bootFlushesPageCache(): void
    {
        static::saved(fn () => self::flushPageCacheAfterCommit());
        static::deleted(fn () => self::flushPageCacheAfterCommit());
    }

    /**
     * Vidé après la transaction : un visiteur arrivé entre-temps ne remet pas l'ancienne version en cache.
     */
    protected static function flushPageCacheAfterCommit(): void
    {
        DB::afterCommit(fn () => app(PageCache::class)->flush());
    }
}
