<?php

use App\Models\User;
use App\Models\Admin;

return [

    // AUTENTIKASI DEFAULT

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    // GUARD ADMIN DAN ANGGOTA

    'guards' => [

        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

    ],

    // MODEL AUTENTIKASI

    'providers' => [

        'users' => [
            'driver' => 'eloquent',
            'model' => User::class,
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => Admin::class,
        ],

    ],

    // RESET PASSWORD ANGGOTA

    'passwords' => [

        'users' => [
            'provider' => 'users',
            'table' => env(
                'AUTH_PASSWORD_RESET_TOKEN_TABLE',
                'password_reset_tokens'
            ),
            'expire' => 60,
            'throttle' => 60,
        ],

    ],

    // BATAS WAKTU KONFIRMASI PASSWORD

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];