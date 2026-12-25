<?php

namespace App\Support\Challenges;

use App\Support\Challenges\Gestures\Gesture;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Str;

/**
 * Lit une fiche de défi (en-tête, puis sections) et la vérifie.
 * Il ne connaît aucun type : il enchaîne les gestes déclarés dans config/challenges.php.
 *
 * @phpstan-import-type Block from SheetText
 */
class ChallengeSheetParser
{
    private const string STEP_PREFIX = 'Étape :';

    private const array SECTIONS = ['Contexte', 'Explication', 'Correction', 'À retenir', 'Preuve'];

    public function __construct(private SheetText $text, private Container $container) {}

    /**
     * @throws InvalidChallengeSheet
     */
    public function parse(string $source): ChallengeSheet
    {
        $source = str_replace(["\r\n", "\r"], "\n", $source);

        if (strlen($source) > config('challenges.sheet_max_kilobytes') * 1024) {
            throw new InvalidChallengeSheet('La fiche dépasse '.config('challenges.sheet_max_kilobytes').' Ko.');
        }

        if (! mb_check_encoding($source, 'UTF-8')) {
            throw new InvalidChallengeSheet('La fiche doit être enregistrée en UTF-8.');
        }

        if (preg_match('/^\s*---\n(.*?)\n---\n(.*)$/s', $source, $match) !== 1) {
            throw new InvalidChallengeSheet('La fiche doit commencer par un en-tête entre deux lignes « --- ».');
        }

        $header = $this->header($match[1]);
        [, $sections] = $this->text->split($match[2], '##');

        foreach ($sections as ['titre' => $title]) {
            if (! str_starts_with($title, self::STEP_PREFIX) && ! in_array($title, self::SECTIONS, true)) {
                throw new InvalidChallengeSheet("Section inconnue : « ## {$title} ». Sections possibles : ".implode(', ', self::SECTIONS).', '.self::STEP_PREFIX.' …');
            }
        }

        return new ChallengeSheet(
            title: $this->field($header, 'titre', 120),
            type: $this->declared($header, 'type', 'challenges.types'),
            technology: $this->field($header, 'techno', 60),
            technologyVersion: ($header['version'] ?? '') === '' ? null : $this->field($header, 'version', 60),
            mechanism: $this->field($header, 'mecanisme', 80),
            level: $this->declared($header, 'niveau', 'challenges.levels'),
            payload: [
                'contexte' => $this->text->blocks($this->section($sections, 'Contexte')),
                'etapes' => $this->steps($sections),
                'explication' => $this->text->blocks($this->section($sections, 'Explication')),
                'correction' => $this->text->blocks($this->section($sections, 'Correction', required: false)),
                'aRetenir' => $this->text->inline($this->section($sections, 'À retenir')),
                'preuve' => $this->text->blocks($this->section($sections, 'Preuve', required: false)),
            ],
        );
    }

    /**
     * @param  list<array{titre: string, texte: string}>  $sections
     * @return list<array<string, mixed>>
     */
    private function steps(array $sections): array
    {
        $steps = [];
        /** @var list<Block> $code */
        $code = [];

        foreach ($sections as $section) {
            if (! str_starts_with($section['titre'], self::STEP_PREFIX)) {
                continue;
            }

            $key = trim(substr($section['titre'], strlen(self::STEP_PREFIX)));
            $step = $this->gesture($key)->parse($section['texte'], $code);
            $shown = array_values(array_filter($step['blocs'], fn (array $block): bool => $block['sorte'] === 'code'));
            $code = $shown === [] ? $code : $shown;
            $steps[] = ['geste' => $key, ...$step];
        }

        if ($steps === [] || count($steps) > config('challenges.max_steps')) {
            throw new InvalidChallengeSheet('Une fiche a entre 1 et '.config('challenges.max_steps').' sections « ## Étape : … ».');
        }

        return $steps;
    }

    private function gesture(string $key): Gesture
    {
        $class = config('challenges.gestures')[$key] ?? null;

        if ($class === null) {
            throw new InvalidChallengeSheet("Geste inconnu : « {$key} ». Gestes possibles : ".implode(', ', array_keys(config('challenges.gestures'))).'.');
        }

        return $this->container->make($class);
    }

    /**
     * @return array<string, string>
     */
    private function header(string $text): array
    {
        $header = [];

        foreach (explode("\n", $text) as $line) {
            if (preg_match('/^([a-z_]+)\s*:\s*(.*)$/', trim($line), $match) === 1) {
                $header[$match[1]] = trim($match[2]);
            }
        }

        return $header;
    }

    /**
     * @param  array<string, string>  $header
     */
    private function field(array $header, string $key, int $max): string
    {
        $value = $header[$key] ?? '';

        if ($value === '' || mb_strlen($value) > $max) {
            throw new InvalidChallengeSheet("En-tête : « {$key} » est obligatoire, {$max} caractères au plus.");
        }

        return $value;
    }

    /**
     * Valeur d'une liste fermée, écrite par sa clé ou par son nom (« Débutant »).
     *
     * @param  array<string, string>  $header
     */
    private function declared(array $header, string $key, string $config): string
    {
        $value = Str::slug($this->field($header, $key, 60));
        $allowed = array_keys(config($config));

        if (! in_array($value, $allowed, true)) {
            throw new InvalidChallengeSheet("En-tête : « {$key} » vaut « {$header[$key]} ». Valeurs possibles : ".implode(', ', $allowed).'.');
        }

        return $value;
    }

    /**
     * @param  list<array{titre: string, texte: string}>  $sections
     */
    private function section(array $sections, string $title, bool $required = true): string
    {
        foreach ($sections as $section) {
            if ($section['titre'] === $title && $section['texte'] !== '') {
                return $section['texte'];
            }
        }

        if ($required) {
            throw new InvalidChallengeSheet("Il manque la section « ## {$title} ».");
        }

        return '';
    }
}
