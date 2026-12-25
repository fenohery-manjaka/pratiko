<?php

namespace App\Services;

use App\Support\Challenges\Gestures\Gesture;
use Illuminate\Contracts\Container\Container;

/**
 * Modèle de fiche pour chaque type, tiré de sa déclaration dans config/challenges.php.
 */
class ChallengeTemplate
{
    public function __construct(private Container $container) {}

    /**
     * @return array<string, string> Fiche d'exemple par type.
     */
    public function all(): array
    {
        /** @var array<string, array<string, mixed>> $types */
        $types = config('challenges.types');
        $sheets = [];

        foreach (array_keys($types) as $type) {
            $sheets[$type] = $this->sheet($type);
        }

        return $sheets;
    }

    private function sheet(string $type): string
    {
        $key = config("challenges.types.{$type}.gesture") ?? array_key_first(config('challenges.gestures'));
        /** @var Gesture $gesture */
        $gesture = $this->container->make(config("challenges.gestures.{$key}"));

        return <<<MD
            ---
            titre: Un titre court
            type: {$type}
            techno: Laravel
            version: 13
            mecanisme: Droits d'accès
            niveau: Débutant
            ---

            ## Contexte

            Où se passe la scène, en une ou deux phrases.

            ## Étape : {$key}

            {$gesture->example()}

            ## Explication

            Pourquoi, en quelques phrases simples.

            ## Correction

            ```php
            // Le code corrigé (facultatif).
            ```

            ## À retenir

            Une phrase qu'on retient.

            ## Preuve

            Ce que l'exécution a montré (facultatif).

            MD;
    }
}
