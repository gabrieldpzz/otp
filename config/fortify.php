<?php

use Laravel\Fortify\Features;

return [

    'guard' => 'web',

    'passwords' => 'users',

    // Campos de username/email
    'username' => 'email',
    'email' => 'email',

    'lowercase_usernames' => true,

    // A dónde redirige al autenticar
    'home' => '/',


    // Prefijo / subdominio de rutas Fortify
    'prefix' => '',
    'domain' => null,

    // Middleware de rutas Fortify
    'middleware' => ['web'],

    // Limitadores (dejamos los nombres por defecto)
    'limiters' => [
        'login' => 'login',
        'two-factor' => 'two-factor',
    ],

    // ¡IMPORTANTE! Activar vistas para usar tus blades
    'views' => true,

    // Features activas (SIN duplicados y SIN 2FA nativo de Fortify para no chocar con nuestro TOTP custom)
    'features' => [
        Laravel\Fortify\Features::registration(),
        Laravel\Fortify\Features::resetPasswords(),
        Laravel\Fortify\Features::updateProfileInformation(),
        Laravel\Fortify\Features::updatePasswords(),
        Laravel\Fortify\Features::twoFactorAuthentication([
            'confirmPassword' => true,
        ]),
    ],
];
