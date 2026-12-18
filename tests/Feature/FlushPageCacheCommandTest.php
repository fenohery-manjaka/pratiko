<?php

use App\Services\PageCache;

test('la commande vide le cache des pages publiques', function () {
    $pageCache = Mockery::mock(PageCache::class);
    $pageCache->shouldReceive('flush')->once();
    $this->app->instance(PageCache::class, $pageCache);

    $this->artisan('pratiko:flush-page-cache')->assertSuccessful();
});
