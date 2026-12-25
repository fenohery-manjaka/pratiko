<?php

namespace App\Support\Challenges\Gestures;

use App\Support\Challenges\InvalidChallengeSheet;
use App\Support\Challenges\SheetText;

/**
 * Remettre dans l'ordre : une liste numérotée, écrite dans le bon ordre.
 */
class OrderGesture implements Gesture
{
    private const int MIN_ITEMS = 3;

    private const int MAX_ITEMS = 8;

    public function __construct(private SheetText $text) {}

    public function parse(string $text, array $previousCode): array
    {
        preg_match_all('/^\d+\. (.+)$/m', $text, $items);

        if (count($items[1]) < self::MIN_ITEMS || count($items[1]) > self::MAX_ITEMS) {
            throw new InvalidChallengeSheet(sprintf('« ordonner » demande une liste numérotée de %d à %d éléments.', self::MIN_ITEMS, self::MAX_ITEMS));
        }

        return [
            'blocs' => $this->text->blocks(trim((string) preg_replace('/^\d+\. .+$/m', '', $text))),
            'elements' => array_map($this->text->inline(...), $items[1]),
        ];
    }

    public function example(): string
    {
        return <<<'MD'
            Remets dans l'ordre.

            1. La première étape
            2. La deuxième étape
            3. La troisième étape
            MD;
    }
}
