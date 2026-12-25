<?php

namespace App\Support\Challenges\Gestures;

use App\Support\Challenges\InvalidChallengeSheet;
use App\Support\Challenges\SheetText;

/**
 * Un geste du joueur : il lit son étape dans la fiche et la rend prête à jouer.
 *
 * @phpstan-import-type Block from SheetText
 */
interface Gesture
{
    /**
     * @param  list<Block>  $previousCode  Code montré à l'étape d'avant, repris si celle-ci n'en a pas.
     * @return array<string, mixed> Au moins « blocs », la consigne à afficher.
     *
     * @throws InvalidChallengeSheet
     */
    public function parse(string $text, array $previousCode): array;

    /**
     * Étape d'exemple, valable telle quelle, pour le modèle de fiche.
     */
    public function example(): string;
}
