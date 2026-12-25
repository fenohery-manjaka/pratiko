<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Comptes des visiteurs
    |--------------------------------------------------------------------------
    |
    | Un seul compte, facultatif, pour tous les outils. Séparé des comptes du CMS
    | (table `users`) : un membre n'a aucun droit dans l'administration.
    |
    */

    'login_link_minutes' => 30,

    // Une sauvegarde d'outil plus lourde est refusée.
    'tool_data_max_kilobytes' => 200,

    // Compte demandé mais jamais ouvert.
    'unconfirmed_retention_days' => 7,

    // Compte plus utilisé : effacé avec ses données.
    'inactive_retention_days' => 730,

];
