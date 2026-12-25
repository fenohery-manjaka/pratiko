<?php

namespace App\Support\Challenges;

/**
 * Bilan d'un import de fiches (adresses des défis, erreurs par fichier).
 */
final class ImportReport
{
    /** @var list<string> */
    public array $created = [];

    /** @var list<string> */
    public array $updated = [];

    /** @var list<string> */
    public array $unchanged = [];

    /** @var list<string> Modifiés à la main depuis l'import : laissés tels quels. */
    public array $kept = [];

    /** @var array<string, string> */
    public array $errors = [];

    public function summary(): string
    {
        $parts = array_filter([
            'créé(s) en brouillon' => count($this->created),
            'mis à jour' => count($this->updated),
            'inchangé(s)' => count($this->unchanged),
            'gardé(s) car modifié(s) à la main' => count($this->kept),
            'refusé(s)' => count($this->errors),
        ]);

        return $parts === []
            ? 'Aucune fiche trouvée.'
            : implode(', ', array_map(fn (string $label, int $count): string => "{$count} {$label}", array_keys($parts), $parts)).'.';
    }
}
