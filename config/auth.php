<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Valores Predeterminados de Autenticación
    |--------------------------------------------------------------------------
    |
    | Esta opción define el "guard" de autenticación predeterminado y el
    | "broker" de restablecimiento de contraseña para tu aplicación. Puedes
    | cambiar estos valores según sea necesario, pero son un comienzo perfecto
    | para la mayoría de las aplicaciones.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | "Guards" de Autenticación
    |--------------------------------------------------------------------------
    |
    | A continuación, puedes definir cada "guard" de autenticación para tu
    | aplicación. Por supuesto, se ha definido una configuración predeterminada
    | que utiliza el almacenamiento de sesión y el proveedor de usuarios Eloquent.
    |
    | Todos los guards de autenticación tienen un proveedor de usuarios, que define
    | cómo se recuperan realmente los usuarios de tu base de datos u otro sistema
    | de almacenamiento utilizado por la aplicación. Normalmente, se utiliza Eloquent.
    |
    | Soportado: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Proveedores de Usuarios
    |--------------------------------------------------------------------------
    |
    | Todos los guards de autenticación tienen un proveedor de usuarios, que define
    | cómo se recuperan realmente los usuarios de tu base de datos u otro sistema
    | de almacenamiento utilizado por la aplicación. Normalmente, se utiliza Eloquent.
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Restablecimiento de Contraseñas
    |--------------------------------------------------------------------------
    |
    | Estas opciones de configuración especifican el comportamiento de la
    | funcionalidad de restablecimiento de contraseña de Laravel, incluyendo
    | la tabla utilizada para el almacenamiento de tokens y el proveedor de
    | usuarios que se invoca para recuperar realmente a los usuarios.
    |
    | El tiempo de expiración es el número de minutos que cada token de
    | restablecimiento se considerará válido. Esta característica de seguridad
    | mantiene los tokens con una vida corta para que tengan menos tiempo de ser
    | adivinados. Puedes cambiar esto según sea necesario.
    |
    | La configuración de "throttle" es el número de segundos que un usuario debe
    | esperar antes de generar más tokens de restablecimiento de contraseña. Esto
    | evita que el usuario genere rápidamente una cantidad muy grande de tokens.
    |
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
    | Tiempo de Expiración de la Confirmación de Contraseña
    |--------------------------------------------------------------------------
    |
    | Aquí puedes definir el número de segundos antes de que expire una ventana
    | de confirmación de contraseña y se pida a los usuarios que vuelvan a
    | introducir su contraseña a través de la pantalla de confirmación. Por
    | defecto, el tiempo de expiración dura tres horas.
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
