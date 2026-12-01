<?php

use App\Models\Admin;
use App\Models\Pengajar;
use App\Models\Siswa;
use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Kita tambahkan 3 guard baru (admin, pengajar, siswa) selain guard
    | default 'web'. Masing-masing punya provider terpisah.
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admin',
        ],

        'pengajar' => [
            'driver' => 'session',
            'provider' => 'pengajar',
        ],

        'siswa' => [
            'driver' => 'session',
            'provider' => 'siswa',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | Setiap guard punya provider Eloquent sendiri yang menunjuk ke model
    | yang berbeda. Ini memungkinkan login terpisah per-role tanpa tabel
    | polymorphic.
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        'admin' => [
            'driver' => 'eloquent',
            'model' => Admin::class,
        ],

        'pengajar' => [
            'driver' => 'eloquent',
            'model' => Pengajar::class,
        ],

        'siswa' => [
            'driver' => 'eloquent',
            'model' => Siswa::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
