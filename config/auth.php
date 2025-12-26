<?php

return [
    'defaults' => [
        'guard' => 'sanctum',
        'passwords' => 'professeurs',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'professeurs',
        ],
        'sanctum' => [
            'driver' => 'sanctum',
            'provider' => null,
        ],
    ],

    'providers' => [
        'administrateurs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Administrateur::class,
        ],
        'professeurs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Professeur::class,
        ],
    ],

    'passwords' => [
        'professeurs' => [
            'provider' => 'professeurs',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
