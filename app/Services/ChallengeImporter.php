<?php

namespace App\Services;

use App\Models\Challenge;
use App\Support\Challenges\ImportReport;
use App\Support\Challenges\InvalidChallengeSheet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Importe des fiches, une par fichier. Le nom du fichier, sans son numéro, donne l'adresse du défi.
 * Relancé, il ne remplace jamais une fiche modifiée dans l'administration.
 */
class ChallengeImporter
{
    public function __construct(private ChallengeEditor $editor) {}

    /**
     * @param  array<string, string>  $sheets  Contenu des fiches, par nom de fichier.
     */
    public function import(array $sheets): ImportReport
    {
        $report = new ImportReport;

        foreach ($sheets as $filename => $source) {
            try {
                DB::transaction(fn () => $this->importOne($this->slug($filename), $source, $report));
            } catch (InvalidChallengeSheet $exception) {
                $report->errors[$filename] = $exception->getMessage();
            }
        }

        return $report;
    }

    private function importOne(string $slug, string $source, ImportReport $report): void
    {
        $challenge = Challenge::query()->where('slug', $slug)->first();

        if ($challenge === null) {
            $this->remember($this->editor->create($source, $slug));
            $report->created[] = $slug;

            return;
        }

        if (! $challenge->isUntouchedSinceImport()) {
            $report->kept[] = $slug;

            return;
        }

        $this->remember($this->editor->update($challenge, $source));

        if ($challenge->wasChanged('source')) {
            $report->updated[] = $slug;
        } else {
            $report->unchanged[] = $slug;
        }
    }

    private function remember(Challenge $challenge): void
    {
        $hash = Challenge::hashOf($challenge->source);

        if ($challenge->imported_hash !== $hash) {
            Challenge::query()->whereKey($challenge->id)->update(['imported_hash' => $hash]);
        }
    }

    private function slug(string $filename): string
    {
        $slug = Str::slug((string) preg_replace('/^\d+[-_ ]*/', '', pathinfo($filename, PATHINFO_FILENAME)));

        return Str::limit($slug === '' ? 'defi' : $slug, 110, '');
    }
}
