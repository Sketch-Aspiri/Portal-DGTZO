<?php

/*
 * Catálogo de subsistemas del Sistema de Gestión Territorial Zona Oriente Tren Maya.
 * Agregar un subsistema nuevo = agregar una entrada aquí (clave, nombre, URL y roles).
 */
return [
    'dashboard' => [
        'nombre' => 'Dashboard',
        'descripcion' => 'Seguimiento de estaciones, insumos, asistencia y facturas de la Zona Oriente.',
        'url' => env('SUBSISTEMA_DASHBOARD_URL', 'https://dashboard.zonaorientetm.tech'),
        'roles' => [
            'jefe_zona' => 'Jefe de Zona',
            'administrador' => 'Administrador',
            'edificio' => 'Edificio',
            'estacion' => 'Estación',
        ],
        // Roles con alcance amplio: solo un administrador del portal puede otorgarlos.
        'roles_privilegiados' => ['jefe_zona', 'administrador', 'edificio'],
    ],
    'tickets' => [
        'nombre' => 'Tickets',
        'descripcion' => 'Solicitudes, actividades y seguimiento del trabajo de cada equipo.',
        'url' => env('SUBSISTEMA_TICKETS_URL', 'https://tickets.zonaorientetm.tech'),
        'roles' => [
            'administrador' => 'Administrador',
            'jefe_zona' => 'Jefe de zona',
            'coordinador' => 'Coordinador',
            'empleado' => 'Empleado',
        ],
        'roles_privilegiados' => ['administrador', 'jefe_zona'],
    ],

    // Oficios y correspondencia: aparece en el catalogo solo cuando se define SUBSISTEMA_OFICIOS_URL.
    ...(env('SUBSISTEMA_OFICIOS_URL') ? ['oficios' => [
        'nombre' => 'Oficios',
        'descripcion' => 'Folios, turnado y seguimiento de oficios y correspondencia de la Zona Oriente.',
        'url' => env('SUBSISTEMA_OFICIOS_URL'),
        'roles' => [
            'jefe_zona' => 'Jefe de Zona',
            'administrador' => 'Administrador',
            'edificio' => 'Edificio',
            'estacion' => 'Estación',
            'personal' => 'Personal',
        ],
        'roles_privilegiados' => ['jefe_zona', 'administrador', 'edificio'],
    ]] : []),

    // Temayin IA (chatbot con los manuales): aparece en el catalogo solo cuando se define SUBSISTEMA_TEMAYIN_URL.
    ...(env('SUBSISTEMA_TEMAYIN_URL') ? ['temayin' => [
        'nombre' => 'Temayin IA',
        'descripcion' => 'Asistente con los manuales de los sistemas; usa tu propia clave de IA.',
        'url' => env('SUBSISTEMA_TEMAYIN_URL'),
        'roles' => [
            'usuario' => 'Usuario',
            'administrador' => 'Administrador',
        ],
        'roles_privilegiados' => ['administrador'],
    ]] : []),
];
