<?php

/*
 * Socle des preuves. Le code exécuté est celui que le jeu affiche : il sort du
 * moteur (ChallengeSheetParser), jamais d'une copie.
 *
 * Lancé seul, ce fichier écrit en JSON le code de toutes les fiches (lu par javascript.mjs).
 */

use App\Support\Challenges\ChallengeSheetParser;
use Illuminate\Contracts\Console\Kernel;

$racine = dirname(__DIR__, 3);
require_once $racine.'/vendor/autoload.php';
$app = require $racine.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

/**
 * @return array<string, array<string, list<string>>> Numéro de fiche => endroit => blocs de code.
 */
function fiches(): array
{
    static $fiches = null;

    if ($fiches !== null) {
        return $fiches;
    }

    $codes = fn (array $blocs): array => array_values(array_map(
        fn (array $bloc): string => implode("\n", $bloc['lignes']),
        array_filter($blocs, fn (array $bloc): bool => $bloc['sorte'] === 'code'),
    ));

    foreach (glob(dirname(__DIR__).'/[0-9][0-9]-*.md') ?: [] as $chemin) {
        $contenu = app(ChallengeSheetParser::class)->parse((string) file_get_contents($chemin))->payload;
        $fiche = ['contexte' => $codes($contenu['contexte']), 'explication' => $codes($contenu['explication']), 'correction' => $codes($contenu['correction'])];

        foreach ($contenu['etapes'] as $e => $etape) {
            $fiche["etape{$e}"] = $codes($etape['blocs']);

            foreach ($etape['choix'] ?? [] as $c => $choix) {
                $fiche["etape{$e}.choix{$c}"] = [...$codes($choix['blocs']), html_entity_decode(strip_tags($choix['titre']))];
            }
        }

        $fiches[substr(basename($chemin), 0, 2)] = $fiche;
    }

    return $fiches;
}

function code(string $numero, string $endroit, int $rang = 0): string
{
    return fiches()[$numero][$endroit][$rang] ?? exit("ÉCHEC {$numero} | code introuvable : {$endroit}, bloc {$rang}\n");
}

/** Une modification telle qu'elle sera (« + ») ou telle qu'elle était (« - »). */
function version(string $diff, string $signe): string
{
    $retire = $signe === '+' ? '-' : '+';
    $lignes = array_filter(explode("\n", $diff), fn (string $ligne): bool => ! str_starts_with($ligne, $retire));

    return implode("\n", array_map(fn (string $ligne): string => substr($ligne, 1), $lignes));
}

function verifier(string $numero, string $nom, mixed $obtenu, mixed $attendu): void
{
    $ok = $obtenu === $attendu;
    $GLOBALS['echecs'] = ($GLOBALS['echecs'] ?? 0) + ($ok ? 0 : 1);
    echo ($ok ? 'OK' : 'ÉCHEC')." {$numero} | {$nom} : ".json_encode($obtenu, JSON_UNESCAPED_UNICODE)
        .($ok ? '' : ' au lieu de '.json_encode($attendu, JSON_UNESCAPED_UNICODE))."\n";
}

/** Serveur jetable seulement : ces preuves effacent toutes les tables de leur base. */
function port(string $nom): int
{
    $port = (int) getenv($nom);

    return $port === 0 || $port === 3306
        ? exit("ÉCHEC 00 | donner {$nom}, le port d'un serveur jetable (3306 est refusé)\n")
        : $port;
}

if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    echo json_encode(fiches(), JSON_THROW_ON_ERROR);
}
