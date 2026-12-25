<?php

namespace App\Support\Challenges\Gestures;

use App\Support\Challenges\InvalidChallengeSheet;
use App\Support\Challenges\SheetText;

/**
 * Choisir une ou plusieurs réponses : « ### [x] Bon choix », « ### [ ] Autre choix ».
 * Une ligne « > … » sous un choix explique pourquoi il est bon ou mauvais.
 */
class ChooseGesture implements Gesture
{
    private const int MIN_CHOICES = 2;

    private const int MAX_CHOICES = 6;

    public function __construct(private SheetText $text) {}

    public function parse(string $text, array $previousCode): array
    {
        [$prompt, $sections] = $this->text->split($text, '###');
        $choices = array_map($this->choice(...), $sections);
        $right = count(array_filter($choices, fn (array $choice): bool => $choice['juste']));

        if (count($choices) < self::MIN_CHOICES || count($choices) > self::MAX_CHOICES) {
            throw new InvalidChallengeSheet(sprintf('« choisir » demande entre %d et %d choix, %d trouvé(s).', self::MIN_CHOICES, self::MAX_CHOICES, count($choices)));
        }

        if ($right === 0 || $right === count($choices)) {
            throw new InvalidChallengeSheet('« choisir » demande au moins un bon choix « ### [x] » et un mauvais « ### [ ] ».');
        }

        return ['blocs' => $this->text->blocks($prompt), 'choix' => $choices, 'multiple' => $right > 1];
    }

    public function example(): string
    {
        return <<<'MD'
            Que penses-tu de ce code ?

            ```php app/Exemple.php
            public function show(Facture $facture)
            {
                return view('factures.show', compact('facture'));
            }
            ```

            ### [x] Le bon choix

            > Pourquoi c'est le bon.

            ### [ ] Un autre choix

            > Pourquoi il ne tient pas.
            MD;
    }

    /**
     * @param  array{titre: string, texte: string}  $section
     * @return array{titre: string, blocs: list<array<string, mixed>>, juste: bool, retour: string|null}
     */
    private function choice(array $section): array
    {
        if (preg_match('/^\[([ x])\] (.+)$/', $section['titre'], $match) !== 1) {
            throw new InvalidChallengeSheet("Choix mal écrit : « {$section['titre']} ». Écris « ### [x] … » ou « ### [ ] … ».");
        }

        // Le retour est la citation finale ; un « > » dans un bloc de code n'en est pas un.
        $hasFeedback = preg_match('/(?:^|\n)((?:> ?[^\n]*(?:\n|$))+)$/', $section['texte'], $quote) === 1;
        $feedback = $hasFeedback ? trim((string) preg_replace('/^> ?/m', '', $quote[1])) : '';
        $body = $hasFeedback ? substr($section['texte'], 0, -strlen($quote[1])) : $section['texte'];

        return [
            'titre' => $this->text->inline($match[2]),
            'blocs' => $this->text->blocks(trim($body)),
            'juste' => $match[1] === 'x',
            'retour' => $feedback === '' ? null : $this->text->inline(str_replace("\n", ' ', $feedback)),
        ];
    }
}
