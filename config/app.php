<?php

return [

    // ...

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    // ✅ Correction ici : suppression de l'appel invalide à une classe dans array_filter
    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    // ...

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
