<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Réglages par défaut du site
    |--------------------------------------------------------------------------
    |
    | Valeurs utilisées tant que l'administrateur ne les a pas changées dans
    | l'écran Réglages du CMS (table `settings`, service SiteSettings).
    |
    */

    'settings' => [
        'site_name' => 'pratiko',
        'site_tagline' => 'Calculs et conseils pour construire et rénover',
        'site_description' => 'Outils gratuits et guides clairs pour calculer, mesurer et réussir tes travaux : escalier, marches, trémie et plus encore.',
        'publisher_name' => 'MJ Stack',
        'contact_email' => env('MAIL_FROM_ADDRESS', 'contact@example.com'),
        'adsense_client' => null,
        'adsense_slots' => [
            'post_intro' => null,
            'post_middle' => null,
            'post_end' => null,
            'tool_below' => null,
            'tool_text' => null,
        ],
        'ads_txt' => null,
        'search_console_verification' => null,
        'umami_script_url' => null,
        'umami_website_id' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Durées
    |--------------------------------------------------------------------------
    */

    'contact_retention_days' => 365,

    'page_cache_seconds' => 3600,

    /*
    |--------------------------------------------------------------------------
    | Paramètres d'URL qui peuvent changer le HTML rendu par le serveur
    |--------------------------------------------------------------------------
    |
    | Une page publique dont l'URL contient un autre paramètre n'est pas mise
    | en cache (ex. utm_source), pour ne pas remplir le cache avec des copies.
    | Les valeurs d'un outil (?h=280) sont lues par le navigateur seulement :
    | elles sont ignorées pour le cache, la page servie est la même.
    |
    */

    'page_cache_query_keys' => ['page'],

    'page_cache_ignored_query_keys' => ['h', 'l', 'w', 'mh', 'e', 'tl', 'tf', 'rh'],

    /*
    |--------------------------------------------------------------------------
    | Composants d'outil
    |--------------------------------------------------------------------------
    |
    | Liste fermée des calculateurs Vue qu'une page d'outil peut monter. Le CMS
    | propose ces clés ; chaque entrée Vite n'est chargée que sur sa page.
    |
    */

    'tool_components' => [
        'escalier' => [
            'label' => 'Calcul d\'escalier droit',
            'entry' => 'resources/js/tools/escalier/main.ts',
        ],
    ],

];
