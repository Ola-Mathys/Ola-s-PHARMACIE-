<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Paramètres DomPDF
    |--------------------------------------------------------------------------
    */

    'show_warnings' => false,
    'public_path' => null,
    'convert_entities' => true,
    'options' => [
        /**
         * Police par défaut supportant l'UTF-8
         * DejaVu Sans gère les accents, apostrophes et caractères spéciaux
         */
        'default_font' => 'DejaVu Sans',

        /**
         * Activer les polices distantes (ex: Google Fonts)
         */
        'enable_remote' => true,

        /**
         * Désactiver les erreurs PHP
         */
        'log_output_file' => null,

        /**
         * Autoriser les téléchargements distants (images)
         */
        'isRemoteEnabled' => true,

        /**
         * Autoriser le html5
         */
        'isHtml5ParserEnabled' => true,

        /**
         * Mémoire allouée (si PDF volumineux)
         */
        'memory_limit' => '256M',

        /**
         * Délai d'exécution
         */
        'timeout' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | Police par défaut (alternative)
    |--------------------------------------------------------------------------
    */
    'defaultFont' => 'DejaVu Sans',

];