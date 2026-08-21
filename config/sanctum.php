<?php

use Laravel\Sanctum\Sanctum;

return [

    /*
    |--------------------------------------------------------------------------
    | Stateful Domains
    |--------------------------------------------------------------------------
    |
    | Les requêtes des domaines suivants reçoivent les cookies d'état. Ces domaines
    | doivent également inclure les ports sur lesquels ils sont servis.
    |
    */

    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', implode(',', array_unique(array_filter([
        'localhost',
        'localhost:3000',
        '127.0.0.1',
        '127.0.0.1:8000',
        '::1',
        parse_url(Sanctum::currentApplicationUrlWithPort(), PHP_URL_HOST),
    ]))))),

    /*
    |--------------------------------------------------------------------------
    | Expiration des tokens
    |--------------------------------------------------------------------------
    |
    | ... (reste du fichier)
    |
    */

    // ... le reste de votre configuration
];
