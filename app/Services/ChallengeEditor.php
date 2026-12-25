<?php

namespace App\Services;

use App\Models\Challenge;
use App\Support\Challenges\ChallengeSheetParser;
use App\Support\Challenges\InvalidChallengeSheet;
use Illuminate\Support\Str;

/**
 * Seul chemin pour écrire un défi, depuis l'administration comme depuis l'import.
 */
class ChallengeEditor
{
    public function __construct(private ChallengeSheetParser $parser) {}

    /**
     * Crée un défi en brouillon.
     *
     * @throws InvalidChallengeSheet
     */
    public function create(string $source, ?string $slug = null): Challenge
    {
        $challenge = $this->fill(new Challenge, $source);
        $challenge->slug = $this->freeSlug($slug ?? Str::slug($challenge->title));
        $challenge->save();

        return $challenge;
    }

    /**
     * @throws InvalidChallengeSheet
     */
    public function update(Challenge $challenge, string $source): Challenge
    {
        $this->fill($challenge, $source)->save();

        return $challenge;
    }

    private function fill(Challenge $challenge, string $source): Challenge
    {
        $source = str_replace(["\r\n", "\r"], "\n", trim($source))."\n";
        $sheet = $this->parser->parse($source);

        return $challenge->fill([
            'title' => $sheet->title,
            'type' => $sheet->type,
            'technology' => $sheet->technology,
            'technology_version' => $sheet->technologyVersion,
            'mechanism' => $sheet->mechanism,
            'level' => $sheet->level,
            'source' => $source,
            'payload' => $sheet->payload,
        ]);
    }

    private function freeSlug(string $slug): string
    {
        $base = Str::limit($slug === '' ? 'defi' : $slug, 110, '');
        $candidate = $base;

        for ($number = 2; Challenge::query()->where('slug', $candidate)->exists(); $number++) {
            $candidate = "{$base}-{$number}";
        }

        return $candidate;
    }
}
