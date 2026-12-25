<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Contenus de départ du site. Sans danger à relancer : rien n'est écrasé.
     */
    public function run(): void
    {
        $this->call([
            PageSeeder::class,
            ToolSeeder::class,
            ChallengeGameSeeder::class,
            LocalAdminSeeder::class,
        ]);
    }
}
