<?php
declare(strict_types=1);

ini_set('display_errors', '0');
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/.');
define('RUTA_BASE', $base);
$ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$ruta = substr($ruta, strlen($base)) ?: '/';
if ($ruta === '/index.php') {
    header('Location: ' . $base . '/', true, 302);
    exit();
}
if (str_starts_with($ruta, '/assets/') || str_starts_with($ruta, '/public/')) {
    $archivo = realpath(__DIR__ . $ruta);
    $tipos = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'svg' => 'image/svg+xml',
        'jpg' => 'image/jpeg',
        'ogg' => 'audio/ogg',
        'wav' => 'audio/wav',
    ];
    $extension = $archivo ? pathinfo($archivo, PATHINFO_EXTENSION) : '';
    if (
        !$archivo ||
        !(str_starts_with($archivo, __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR) ||
          str_starts_with($archivo, __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR)) ||
        !is_file($archivo) ||
        !isset($tipos[$extension])
    ) {
        http_response_code(404);
        exit('Recurso no encontrado.');
    }
    header('Content-Type: ' . $tipos[$extension]);
    header('Cache-Control: public, max-age=3600');
    readfile($archivo);
    exit();
}
if (
    preg_match(
        '#^/(?:controllers|models|views|core|services|repositories|config|data|storage|node_modules|tests|docs|tools|resources|iniciar\.php|enrutador\.php|\.)#',
        $ruta,
    )
) {
    http_response_code(403);
    exit('Acceso no permitido.');
}
$aplicacion = require __DIR__ . '/iniciar.php';
$aplicacion->atender($ruta, $_SERVER['REQUEST_METHOD'] ?? 'GET');
