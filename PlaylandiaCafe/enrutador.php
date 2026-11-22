<?php
declare(strict_types=1);
// Solo para el servidor local de PHP. En Apache se utiliza .htaccess.
// Todas las peticiones pasan por index.php, que limita el acceso a los recursos públicos.
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
