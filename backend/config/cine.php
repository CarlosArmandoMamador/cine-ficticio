<?php

return [

    /*
    | Minutos que se retienen los asientos de una reservación pendiente (RB-07).
    */
    'retencion_minutos' => (int) env('CINE_RETENCION_MINUTOS', 10),

    /*
    | Minutos de preparación y limpieza entre funciones de una misma sala (RF-05).
    */
    'limpieza_minutos' => (int) env('CINE_LIMPIEZA_MINUTOS', 15),

    /*
    | Horas antes de la función hasta las que el cliente puede cancelar (D-07).
    */
    'cancelacion_cliente_horas' => (int) env('CINE_CANCELACION_CLIENTE_HORAS', 2),

        /*
    | Cuenta del primer administrador (la crea UsuarioSeeder). Salen del .env.
    */
    'admin_inicial' => [
        'nombre' => env('ADMIN_NOMBRE', 'Administrador'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];