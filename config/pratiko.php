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
        'site_tagline' => 'Des outils et des guides pour régler un problème concret',
        'site_description' => 'Des outils gratuits pour régler un problème concret en quelques minutes, des guides pour le comprendre et bientôt des formations.',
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

    'page_cache_ignored_query_keys' => ['h', 'l', 'w', 'mh', 'e', 'tl', 'tf', 'rh', 'defi'],

    /*
    |--------------------------------------------------------------------------
    | Accueil
    |--------------------------------------------------------------------------
    |
    | « Je veux… » n'apparaît qu'à partir de ce nombre d'outils publiés : avec
    | un seul outil, l'accueil ferait croire que le site ne parle que de lui.
    |
    */

    'home_goals_min_tools' => 3,

    'home_domain_links' => 4,

    /*
    |--------------------------------------------------------------------------
    | Composants d'outil
    |--------------------------------------------------------------------------
    |
    | Liste fermée des outils Vue qu'une page d'outil peut monter. Le CMS
    | propose ces clés ; chaque entrée Vite n'est chargée que sur sa page.
    | - goal : la phrase de l'outil dans « Je veux… » sur l'accueil ;
    | - domain : le slug de la catégorie où l'accueil range l'outil ;
    | - own_suggestions : l'outil affiche lui-même l'étape suivante, au bon
    |   moment ; sinon elle est placée sous l'outil.
    |
    */

    'tool_components' => [
        'escalier' => [
            'label' => 'Calcul d\'escalier droit',
            'entry' => 'resources/js/tools/escalier/main.ts',
            'goal' => 'Prévoir un escalier',
            'domain' => 'maison',
        ],
        'defis' => [
            'label' => 'Jeu de défis sur le code de l\'IA',
            'entry' => 'resources/js/tools/defis/main.ts',
            'goal' => 'Garder la main sur le code de l\'IA',
            'domain' => 'numerique',
            'own_suggestions' => true,
        ],
    ],

];
