<?php

namespace App\Console\Commands;

use App\Services\PageCache;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('pratiko:flush-page-cache')]
#[Description('Vide le cache des pages publiques (à lancer après chaque mise en ligne)')]
class FlushPageCache extends Command
{
    public function handle(PageCache $pageCache): int
    {
        $pageCache->flush();

        $this->components->info('Cache des pages publiques vidé.');

        return self::SUCCESS;
    }
}
