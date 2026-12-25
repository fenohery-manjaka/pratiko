<?php

namespace App\Support\Challenges;

/**
 * Contenu d'une fiche, lu et vérifié.
 */
final readonly class ChallengeSheet
{
    /**
     * @param  array<string, mixed>  $payload  Ce que le jeu affiche : contexte, étapes, explication…
     */
    public function __construct(
        public string $title,
        public string $type,
        public string $technology,
        public ?string $technologyVersion,
        public string $mechanism,
        public string $level,
        public array $payload,
    ) {}
}
