<?php

namespace App\Console\Commands;

use App\Services\ChallengeImporter;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('pratiko:import-challenges {path? : Dossier des fiches .md, depuis la racine du projet}')]
#[Description('Importe les fiches de défis en brouillon, sans remplacer celles modifiées à la main')]
class ImportChallenges extends Command
{
    public function handle(ChallengeImporter $importer): int
    {
        $path = base_path($this->argument('path') ?? config('challenges.sheets_path'));

        if (! File::isDirectory($path)) {
            $this->components->error("Dossier introuvable : {$path}");

            return self::FAILURE;
        }

        $sheets = [];

        foreach (File::glob($path.'/*.md') as $file) {
            $sheets[basename($file)] = File::get($file);
        }

        $report = $importer->import($sheets);

        foreach ($report->errors as $file => $message) {
            $this->components->error("{$file} : {$message}");
        }

        $this->components->info($report->summary());

        return $report->errors === [] ? self::SUCCESS : self::FAILURE;
    }
}
