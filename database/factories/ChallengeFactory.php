<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Support\Challenges\ChallengeSheetParser;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Défi en brouillon par défaut, tiré d'une vraie fiche pour rester cohérent.
 *
 * @extends Factory<Challenge>
 */
class ChallengeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = 'Défi '.fake()->unique()->numberBetween(1, 999_999);
        $source = <<<MD
            ---
            titre: {$title}
            type: valider-ou-refuser
            techno: Laravel
            mecanisme: Droits d'accès
            niveau: Débutant
            ---

            ## Contexte

            Un espace client.

            ## Étape : choisir

            Le code est-il bon ?

            ### [ ] Je valide

            ### [x] Je refuse

            ## Explication

            Il manque un contrôle.

            ## À retenir

            Connecté ne veut pas dire autorisé.

            MD;
        $sheet = app(ChallengeSheetParser::class)->parse($source);

        return [
            'slug' => Str::slug($title),
            'title' => $sheet->title,
            'type' => $sheet->type,
            'technology' => $sheet->technology,
            'mechanism' => $sheet->mechanism,
            'level' => $sheet->level,
            'source' => $source,
            'payload' => $sheet->payload,
            'is_published' => false,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(['is_published' => true, 'published_at' => now()->subDay()]);
    }
}
