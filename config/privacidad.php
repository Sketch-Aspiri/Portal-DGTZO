<?php

declare(strict_types=1);

/*
 * Datos legales del aviso de privacidad (/privacidad). Los define el responsable (área jurídica o Unidad de
 * Transparencia), no el código: mientras estén vacíos, el aviso los muestra como pendientes y no se inventan.
 * Se ponen en el .env del servidor y después `php artisan config:cache`.
 */
return [
    // Denominación oficial del responsable (art. 21, fracción I, de la LGPDPPSO).
    'responsable' => env('PRIVACIDAD_RESPONSABLE'),
    // Domicilio del responsable (fracción I).
    'domicilio' => env('PRIVACIDAD_DOMICILIO'),
    // Artículos y ordenamientos que facultan al responsable para tratar estos datos (fracción III).
    'fundamento' => env('PRIVACIDAD_FUNDAMENTO'),
    // Unidad de Transparencia: domicilio (fracción VI) y, si lo hay, correo para solicitudes ARCO.
    'unidad_domicilio' => env('PRIVACIDAD_UNIDAD_DOMICILIO'),
    'unidad_correo' => env('PRIVACIDAD_UNIDAD_CORREO'),
];
