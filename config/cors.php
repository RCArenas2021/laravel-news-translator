<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Configuración de Intercambio de Recursos de Origen Cruzado (CORS)
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar tus ajustes para el intercambio de recursos de
    | origen cruzado o "CORS". Esto determina qué operaciones de origen cruzado
    | pueden ejecutarse en los navegadores web. Eres libre de ajustar estos
    | ajustes según sea necesario.
    |
    | Para saber más: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
