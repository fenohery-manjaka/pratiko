<?php

namespace App\Support\Challenges\Gestures;

use App\Support\Challenges\InvalidChallengeSheet;
use App\Support\Challenges\SheetText;

/**
 * Toucher des lignes de code : « Attendu : 4, 2:6-9 » (ligne 4 du premier bloc,
 * lignes 6 à 9 du deuxième). Chaque élément est un problème à trouver.
 */
class LinesGesture implements Gesture
{
    public function __construct(private SheetText $text) {}

    public function parse(string $text, array $previousCode): array
    {
        if (preg_match('/^Attendu\s*:\s*(.+)$/m', $text, $match) !== 1) {
            throw new InvalidChallengeSheet('« lignes » demande une ligne « Attendu : 4, 6-9 ».');
        }

        $blocks = $this->text->blocks(trim(str_replace($match[0], '', $text)));
        $code = $this->code($blocks);

        if ($code === []) {
            $code = $previousCode;
            $blocks = [...$blocks, ...$previousCode];
        }

        return [
            'blocs' => $blocks,
            'attendu' => array_map(fn (string $range): array => $this->range(trim($range), $code), explode(',', $match[1])),
        ];
    }

    public function example(): string
    {
        return <<<'MD'
            Touche la ligne fautive.

            ```php app/Exemple.php
            public function show(Facture $facture)
            {
                return view('factures.show', compact('facture'));
            }
            ```

            Attendu : 3
            MD;
    }

    /**
     * @param  list<array<string, mixed>>  $blocks
     * @return list<array<string, mixed>>
     */
    private function code(array $blocks): array
    {
        return array_values(array_filter($blocks, fn (array $block): bool => $block['sorte'] === 'code'));
    }

    /**
     * @param  list<array<string, mixed>>  $code
     * @return array{bloc: int, de: int, a: int}
     */
    private function range(string $range, array $code): array
    {
        if (preg_match('/^(?:(\d+):)?(\d+)(?:-(\d+))?$/', $range, $match, PREG_UNMATCHED_AS_NULL) !== 1) {
            throw new InvalidChallengeSheet("Lignes attendues mal écrites : « {$range} ».");
        }

        $block = (int) ($match[1] ?? 1);
        $from = (int) $match[2];
        $to = (int) ($match[3] ?? $match[2]);
        $lines = $code[$block - 1]['lignes'] ?? null;

        if (! is_array($lines) || $from < 1 || $to < $from || $to > count($lines)) {
            throw new InvalidChallengeSheet("Les lignes attendues « {$range} » n'existent pas dans le code montré.");
        }

        return ['bloc' => $block, 'de' => $from, 'a' => $to];
    }
}
