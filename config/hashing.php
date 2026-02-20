<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Controlador de Hash Predeterminado
    |--------------------------------------------------------------------------
    |
    | Esta opción controla el controlador de hash predeterminado que se utilizará
    | para encriptar contraseñas para tu aplicación. Por defecto, se utiliza el
    | algoritmo bcrypt; sin embargo, eres libre de modificar esta opción si lo deseas.
    |
    | Soportado: "bcrypt", "argon", "argon2id"
    |
    */

    'driver' => env('HASH_DRIVER', 'bcrypt'),

    /*
    |--------------------------------------------------------------------------
    | Opciones de Bcrypt
    |--------------------------------------------------------------------------
    |
    | Aquí puedes especificar las opciones de configuración que deben usarse cuando
    | las contraseñas se encriptan usando el algoritmo Bcrypt. Esto te permitirá
    | controlar la cantidad de tiempo que lleva encriptar la contraseña dada.
    |
    */

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => env('HASH_VERIFY', true),
        'limit' => env('BCRYPT_LIMIT', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | Opciones de Argon
    |--------------------------------------------------------------------------
    |
    | Aquí puedes especificar las opciones de configuración que deben usarse cuando
    | las contraseñas se encriptan usando el algoritmo Argon. Estas te permitirán
    | controlar la cantidad de tiempo que lleva encriptar la contraseña dada.
    |
    */

    'argon' => [
        'memory' => env('ARGON_MEMORY', 65536),
        'threads' => env('ARGON_THREADS', 1),
        'time' => env('ARGON_TIME', 4),
        'verify' => env('HASH_VERIFY', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Re-encriptar al Iniciar Sesión
    |--------------------------------------------------------------------------
    |
    | Establecer esta opción en true le indicará a Laravel que re-encripte
    | automáticamente la contraseña del usuario durante el inicio de sesión si el
    | factor de trabajo configurado para el algoritmo ha cambiado, permitiendo
    | actualizaciones graduales de los hashes.
    |
    */

    'rehash_on_login' => true,

];
