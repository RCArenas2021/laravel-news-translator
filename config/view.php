<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Rutas de Almacenamiento de Vistas
    |--------------------------------------------------------------------------
    |
    | La mayoría de los sistemas de plantillas cargan plantillas desde el disco.
    | Aquí puedes especificar un array de rutas que deben ser revisadas para
    | tus vistas. Por supuesto, la ruta de vista habitual de Laravel ya ha
    | sido registrada para ti.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Ruta de Vistas Compiladas
    |--------------------------------------------------------------------------
    |
    | Esta opción determina dónde se almacenarán todas las plantillas Blade
    | compiladas para tu aplicación. Normalmente, esto es dentro del directorio
    | de almacenamiento. Sin embargo, como es habitual, eres libre de cambiar este valor.
    |
    */

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views'))
    ),

];
