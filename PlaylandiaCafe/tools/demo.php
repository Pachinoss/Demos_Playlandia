<?php
declare(strict_types=1);

// Enrutador exclusivo del servidor local: no utiliza la conexión privada MySQL.
putenv('PLAYLANDIA_MVC_ALMACEN=json');
putenv('PLAYLANDIA_MVC_ENTORNO=demo');
return require dirname(__DIR__) . '/enrutador.php';
