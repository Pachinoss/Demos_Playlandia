<?php
declare(strict_types=1);

return [
    'entorno' => 'demo',
    'almacen' => 'json',
    'demo_local_automatica' => false,
    'carpeta_datos' => dirname(__DIR__) . '/storage/data',
    'carpeta_sesiones' => dirname(__DIR__) . '/storage/sessions',
    'conexion_mysql' => 'mysql:host=127.0.0.1;dbname=playlandia;charset=utf8mb4',
    'usuario_mysql' => '',
    'contrasena_mysql' => '',
    'zona_horaria' => 'Europe/Madrid',
];
