<?php

return [

    'defaults' => [
        'guard' => 'siswa',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'siswa' => [
            'driver' => 'session',
            'provider' => 'siswas',
        ],
        'guru_bk' => [
            'driver' => 'session',
            'provider' => 'guru_bks',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
        'siswas' => [
            'driver' => 'eloquent',
            'model' => App\Models\Siswa::class,
        ],
        'guru_bks' => [
            'driver' => 'eloquent',
            'model' => App\Models\GuruBk::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
