<?php
declare(strict_types=1);

define('RAIZ_APLICACION', __DIR__);

spl_autoload_register(function (string $clase): void {
    $prefijo = 'Playlandia\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;
    }

    $nombre = substr($clase, strlen($prefijo));
    $partes = explode('\\', $nombre);
    $partes[0] = strtolower($partes[0]);
    $archivo = __DIR__ . '/' . implode('/', $partes) . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});

require __DIR__ . '/core/ayudas.php';

$configuracion = require RAIZ_APLICACION . '/config/aplicacion.php';
$archivoLocal = RAIZ_APLICACION . '/config/local.php';
if (is_file($archivoLocal)) {
    $configuracion = array_replace($configuracion, require $archivoLocal);
}

// En XAMPP, las peticiones locales usan las demos persistentes en JSON.
// La configuración privada de MySQL se conserva para el hosting. Se comprueba
// la dirección real del servidor y del cliente, nunca la cabecera Host.
$direccionesLocales = ['127.0.0.1', '::1', '::ffff:127.0.0.1'];
if (
    ($configuracion['demo_local_automatica'] ?? true) &&
    in_array($_SERVER['SERVER_ADDR'] ?? '', $direccionesLocales, true) &&
    in_array($_SERVER['REMOTE_ADDR'] ?? '', $direccionesLocales, true)
) {
    $configuracion['almacen'] = 'json';
}

// Las pruebas y el desarrollo pueden aislar sus datos sin cambiar la configuración privada.
foreach (['almacen', 'carpeta_datos', 'carpeta_sesiones', 'entorno'] as $opcion) {
    $valor = getenv('PLAYLANDIA_MVC_' . strtoupper($opcion));
    if ($valor !== false && $valor !== '') {
        $configuracion[$opcion] = $valor;
    }
}

date_default_timezone_set($configuracion['zona_horaria']);

return new Playlandia\Core\Aplicacion($configuracion);
