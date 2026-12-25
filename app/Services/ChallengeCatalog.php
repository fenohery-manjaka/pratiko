<?php

namespace App\Services;

use App\Models\Challenge;

/**
 * Ce que le jeu doit savoir pour proposer des défis : types, réflexes, rythme et défis publiés.
 */
class ChallengeCatalog
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            ...$this->rules(),
            'defis' => Challenge::query()->published()->orderBy('id')
                ->get(['id', 'slug', 'title', 'type', 'technology', 'technology_version', 'mechanism', 'level'])
                // Un type retiré de la configuration ne doit pas casser le jeu.
                ->filter(fn (Challenge $challenge): bool => array_key_exists($challenge->type, config('challenges.types')))
                ->map(fn (Challenge $challenge): array => $challenge->toCatalogEntry())
                ->values()->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var array<string, array{label: string, reflex: string, hint: string, shuffle: bool}> $types */
        $types = config('challenges.types');

        return [
            'types' => array_map(fn (string $key, array $type): array => [
                'cle' => $key,
                'nom' => $type['label'],
                'reflexe' => $type['reflex'],
                'consigne' => $type['hint'],
                'melanger' => $type['shuffle'],
            ], array_keys($types), $types),
            'reflexes' => self::options('reflexes'),
            'niveaux' => self::options('levels'),
            'raisons' => self::options('report_reasons'),
            'revisions' => config('challenges.review_delays_days'),
            'serie' => config('challenges.series_length'),
        ];
    }

    /**
     * @return list<array{cle: string, nom: string}>
     */
    private static function options(string $key): array
    {
        /** @var array<string, string> $options */
        $options = config("challenges.{$key}");

        return array_map(fn (string $value, string $label): array => ['cle' => $value, 'nom' => $label], array_keys($options), $options);
    }
}
