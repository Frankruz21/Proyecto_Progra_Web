<?php

return [

    /*
    | Datos del obligado tributario emisor (UniLearning).
    | Acuerdo 481-2017, art. 10: la factura debe llevar identificación del emisor.
    | Configúralos en el .env; los valores por defecto son solo de ejemplo.
    */
    'emisor' => [
        'razon_social' => env('FACTURA_RAZON_SOCIAL', 'UniLearning, S. de R.L.'),
        'nombre_comercial' => env('FACTURA_NOMBRE_COMERCIAL', 'UniLearning'),
        'rtn' => env('FACTURA_RTN', '08019999000000'),
        'direccion' => env('FACTURA_DIRECCION', 'Tegucigalpa, M.D.C., Honduras'),
        'telefono' => env('FACTURA_TELEFONO', ''),
        'correo' => env('FACTURA_CORREO', ''),
    ],

    // RTN que se guarda cuando el cliente no lo proporciona (consumidor final).
    // CONFIRMAR con el docente/contador cuál es la convención que se usará.
    'rtn_consumidor_final' => '00000000000000',

    // Umbrales de las alertas del panel de CAI.
    'alerta_dias_vencimiento' => 30,
    'alerta_porcentaje_restante' => 10,
    'alerta_documentos_restantes' => 20,
];
