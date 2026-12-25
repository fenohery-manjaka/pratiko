<?php

use App\Support\Challenges\Gestures\ChooseGesture;
use App\Support\Challenges\Gestures\LinesGesture;
use App\Support\Challenges\Gestures\OrderGesture;

return [

    /*
    |--------------------------------------------------------------------------
    | Gestes : ce que le joueur fait de ses doigts
    |--------------------------------------------------------------------------
    |
    | Le moteur ne connaît que ces gestes. Un défi les enchaîne librement, quel
    | que soit son type. Ajouter un geste = une classe ici, sa correction et son
    | composant (correction.ts et composants.ts dans resources/js/tools/defis).
    |
    */

    'gestures' => [
        'choisir' => ChooseGesture::class,
        'lignes' => LinesGesture::class,
        'ordonner' => OrderGesture::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Réflexes et types de défis
    |--------------------------------------------------------------------------
    |
    | Un type est une simple déclaration : un nom, le réflexe qu'il entretient et
    | une consigne. Aucun code ne dépend d'un type précis.
    | - shuffle : les choix sont mélangés à l'affichage ;
    | - gesture : geste proposé dans le modèle de fiche, sans l'imposer.
    |
    */

    'reflexes' => [
        'comprendre' => 'Comprendre',
        'reperer' => 'Repérer',
        'corriger' => 'Corriger',
        'piloter' => 'Piloter l\'IA',
    ],

    'types' => [
        'predire-le-resultat' => ['label' => 'Prédire le résultat', 'reflex' => 'comprendre', 'hint' => 'Lis le code et dis ce qu\'il va vraiment faire.', 'shuffle' => true, 'gesture' => 'choisir'],
        'remettre-dans-l-ordre' => ['label' => 'Remettre dans l\'ordre', 'reflex' => 'comprendre', 'hint' => 'Replace les étapes dans l\'ordre où elles se passent.', 'shuffle' => false, 'gesture' => 'ordonner'],
        'valider-ou-refuser' => ['label' => 'Valider ou refuser', 'reflex' => 'reperer', 'hint' => 'L\'IA te rend ce code. À toi de trancher.', 'shuffle' => false, 'gesture' => 'choisir'],
        'trouver-la-ligne' => ['label' => 'Trouver la ligne', 'reflex' => 'reperer', 'hint' => 'Touche la ou les lignes fautives.', 'shuffle' => true, 'gesture' => 'lignes'],
        'enqueter' => ['label' => 'Enquêter', 'reflex' => 'reperer', 'hint' => 'Pars de la panne et remonte à la cause.', 'shuffle' => true, 'gesture' => 'choisir'],
        'relire-une-modification' => ['label' => 'Relire une modification', 'reflex' => 'reperer', 'hint' => 'Trouve tous les problèmes, sans fausse alerte.', 'shuffle' => true, 'gesture' => 'lignes'],
        'choisir-la-correction' => ['label' => 'Choisir la correction', 'reflex' => 'corriger', 'hint' => 'Plusieurs corrections semblent bonnes. Une seule tient.', 'shuffle' => true, 'gesture' => 'choisir'],
        'completer-le-code' => ['label' => 'Compléter le code', 'reflex' => 'corriger', 'hint' => 'Choisis le morceau qui manque.', 'shuffle' => true, 'gesture' => 'choisir'],
        'choisir-le-test' => ['label' => 'Choisir le test', 'reflex' => 'piloter', 'hint' => 'Trouve le test qui aurait attrapé le bug.', 'shuffle' => true, 'gesture' => 'choisir'],
        'cadrer-la-demande' => ['label' => 'Cadrer la demande', 'reflex' => 'piloter', 'hint' => 'Choisis la consigne qui aurait évité l\'erreur.', 'shuffle' => true, 'gesture' => 'choisir'],
    ],

    'levels' => [
        'debutant' => 'Débutant',
        'intermediaire' => 'Intermédiaire',
        'avance' => 'Avancé',
    ],

    'report_reasons' => [
        'faux' => 'Ce défi est faux',
        'pas-clair' => 'Ce n\'est pas clair',
        'autre' => 'Autre chose',
    ],

    /*
    |--------------------------------------------------------------------------
    | Rythme du jeu
    |--------------------------------------------------------------------------
    */

    // Un mécanisme raté revient après ces délais ; une fois le dernier passé, il est acquis.
    'review_delays_days' => [1, 3, 7, 21],

    'series_length' => 5,

    /*
    |--------------------------------------------------------------------------
    | Limites d'une fiche
    |--------------------------------------------------------------------------
    */

    'sheets_path' => 'documentation/defis',

    'sheet_max_kilobytes' => 60,

    // PHP écarte sans rien dire les fichiers au-delà de max_file_uploads (20 par défaut).
    'import_max_files' => min(20, (int) ini_get('max_file_uploads') ?: 20),

    'max_steps' => 6,

];
