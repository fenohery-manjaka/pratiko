<?php

namespace App\Support\Challenges;

use App\Services\HtmlSanitizer;
use Illuminate\Support\Str;

/**
 * Découpe le texte d'une fiche. Un titre écrit dans un bloc de code n'est
 * jamais pris pour un titre de la fiche.
 *
 * Tout contenu devient une liste de blocs, « texte » ou « code » : le jeu n'a
 * qu'une façon d'afficher, quel que soit l'endroit de la fiche.
 *
 * @phpstan-type Block array{sorte: 'texte', html: string}|array{sorte: 'code', langage: string, fichier: string|null, lignes: list<string>}
 */
class SheetText
{
    public function __construct(private HtmlSanitizer $sanitizer) {}

    /**
     * Texte placé avant le premier titre, puis une entrée par titre.
     *
     * @return array{0: string, 1: list<array{titre: string, texte: string}>}
     */
    public function split(string $text, string $marker): array
    {
        $before = [];
        $titles = [];
        $texts = [];
        $inCode = false;

        foreach (explode("\n", $text) as $line) {
            if (str_starts_with($line, '```')) {
                $inCode = ! $inCode;
            }

            if (! $inCode && str_starts_with($line, $marker.' ')) {
                $titles[] = trim(substr($line, strlen($marker)));
                $texts[] = [];

                continue;
            }

            if ($texts === []) {
                $before[] = $line;
            } else {
                $texts[count($texts) - 1][] = $line;
            }
        }

        if ($inCode) {
            throw new InvalidChallengeSheet('Un bloc de code n\'est pas refermé (``` manquant).');
        }

        return [
            trim(implode("\n", $before)),
            array_map(fn (string $title, array $lines): array => ['titre' => $title, 'texte' => trim(implode("\n", $lines))], $titles, $texts),
        ];
    }

    /**
     * @return list<Block>
     */
    public function blocks(string $text): array
    {
        $blocks = [];
        $parts = preg_split('/^```([^\n]*)\n(.*?)\n?^```[ \t]*$/ms', $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];

        foreach (array_chunk($parts, 3) as $part) {
            if (trim($part[0]) !== '') {
                $blocks[] = ['sorte' => 'texte', 'html' => $this->sanitizer->clean(Str::markdown($part[0], ['html_input' => 'escape', 'allow_unsafe_links' => false]))];
            }

            if (isset($part[2])) {
                [$language, $file] = array_pad(explode(' ', trim($part[1]), 2), 2, null);
                $blocks[] = ['sorte' => 'code', 'langage' => (string) $language, 'fichier' => $file, 'lignes' => explode("\n", $part[2])];
            }
        }

        return $blocks;
    }

    /**
     * Une ligne de texte, avec gras et code seulement.
     */
    public function inline(string $text): string
    {
        return $this->sanitizer->clean(Str::inlineMarkdown($text, ['html_input' => 'escape', 'allow_unsafe_links' => false]));
    }
}
