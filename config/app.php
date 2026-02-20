<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nombre de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Este valor es el nombre de tu aplicación, que se utilizará cuando el
    | framework necesite colocar el nombre de la aplicación en una notificación
    | u otros elementos de la interfaz de usuario donde se necesite mostrar.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Entorno de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Este valor determina el "entorno" en el que se está ejecutando tu aplicación.
    | Esto puede determinar cómo prefieres configurar varios servicios que utiliza
    | la aplicación. Establece esto en tu archivo ".env".
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Modo Depuración (Debug)
    |--------------------------------------------------------------------------
    |
    | Cuando tu aplicación está en modo depuración, se mostrarán mensajes de error
    | detallados con trazas de pila en cada error que ocurra dentro de tu
    | aplicación. Si está desactivado, se muestra una página de error genérica simple.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Esta URL es utilizada por la consola para generar correctamente las URLs cuando
    | se utiliza la herramienta de línea de comandos Artisan. Debes establecer esto
    | a la raíz de tu aplicación para que esté disponible en los comandos de Artisan.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Zona Horaria de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Aquí puedes especificar la zona horaria predeterminada para tu aplicación, que
    | será utilizada por las funciones de fecha y hora de PHP. La zona horaria
    | se establece en "UTC" por defecto, ya que es adecuada para la mayoría de los casos.
    |
    */

    'timezone' => env('APP_TIMEZONE', 'Europe/Madrid'),

    /*
    |--------------------------------------------------------------------------
    | Configuración Regional de la Aplicación
    |--------------------------------------------------------------------------
    |
    | La configuración regional de la aplicación determina la configuración regional
    | predeterminada que utilizarán los métodos de traducción / localización de Laravel.
    | Esta opción se puede establecer en cualquier configuración regional para la que
    | planees tener cadenas de traducción.
    |
    */

    'locale' => env('APP_LOCALE', 'es'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'es'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'es_ES'),

    /*
    |--------------------------------------------------------------------------
    | Clave de Encriptación
    |--------------------------------------------------------------------------
    |
    | Esta clave es utilizada por los servicios de encriptación de Laravel y debe
    | establecerse en una cadena aleatoria de 32 caracteres para garantizar que
    | todos los valores encriptados sean seguros. Debes hacer esto antes de desplegar
    | la aplicación.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Controlador de Modo Mantenimiento
    |--------------------------------------------------------------------------
    |
    | Estas opciones de configuración determinan el controlador utilizado para determinar
    | y gestionar el estado de "modo mantenimiento" de Laravel. El controlador "cache"
    | permitirá controlar el modo mantenimiento a través de múltiples máquinas.
    |
    | Controladores soportados: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
