<?php
declare(strict_types=1);

// Las pruebas nunca abren MySQL: utilizan exclusivamente una carpeta temporal propia.
$temporal = sys_get_temp_dir() . '/playlandia-reglas-' . bin2hex(random_bytes(6));
putenv('PLAYLANDIA_MVC_ALMACEN=json');
putenv('PLAYLANDIA_MVC_CARPETA_DATOS=' . $temporal . '/data');
putenv('PLAYLANDIA_MVC_CARPETA_SESIONES=' . $temporal . '/sessions');
$aplicacion = require dirname(__DIR__) . '/iniciar.php';

use Playlandia\Models\Estado;
use Playlandia\Core\{ErrorHttp, Sesion};
use Playlandia\Repositories\{AdaptadorEstado, DatosEjemplo};
use Playlandia\Services\{
    AccesoFamilias,
    AccesoPersonal,
    ServicioFamilias,
    ServicioSesiones,
    ServicioMesas,
    ServicioPedidos,
    ServicioCuentas,
    ServicioPersonal,
};

$comprobaciones = 0;
function comprobar(bool $condicion, string $mensaje): void
{
    global $comprobaciones;
    if (!$condicion) {
        throw new RuntimeException($mensaje);
    }
    $comprobaciones++;
}
function rechazar(callable $operacion, string $mensaje): void
{
    try {
        $operacion();
    } catch (ErrorHttp $error) {
        comprobar(true, $mensaje);
        return;
    }
    throw new RuntimeException('Se aceptó una operación inválida: ' . $mensaje);
}

try {
    comprobar(hora('2026-11-15T20:30:00Z') === '21:30', 'Horario local de Madrid en invierno');
    comprobar(hora('2026-07-15T20:30:00Z') === '22:30', 'Horario local de Madrid en verano');
    $adaptador = new AdaptadorEstado();
    foreach (['basico', 'profesional'] as $plan) {
        $original = json_decode(
            file_get_contents(RAIZ_APLICACION . '/data/' . $plan . '.json'),
            true,
        )['estado'];
        $original['campoFuturo'] = ['dato' => 'Se conserva'];
        $original['familyAccounts'] = [
            [
                'familyId' => 'f1',
                'email' => 'actual@example.test',
                'passwordHash' => password_hash('ClaveActual123', PASSWORD_DEFAULT),
            ],
        ];
        $original['extensionRequests'] = [['status' => 'approved', 'sessionId' => 's1']];
        $traducido = $adaptador->aEspanol($original);
        comprobar(isset($traducido['sesiones']), 'Las sesiones actuales se traducen');
        comprobar(
            $adaptador->aFormatoActual($traducido) === $original,
            'Compatibilidad exacta de campos, valores, contraseñas y datos adicionales',
        );
        comprobar(
            password_verify('ClaveActual123', $traducido['cuentas_familia'][0]['contrasena_hash']),
            'Se conservan las contraseñas actuales',
        );
    }
    $repositorio = $aplicacion->repositorio();
    $profesionalAntes = $repositorio->consultar('profesional');
    $familias = new ServicioFamilias();
    $sesiones = new ServicioSesiones();
    $mesas = new ServicioMesas();
    $pedidos = new ServicioPedidos();
    $cuentas = new ServicioCuentas();
    $datos = [
        'nombre' => 'Familia Prueba',
        'responsable' => 'Adulto Prueba',
        'telefono' => '600123456',
        'correo' => 'prueba@example.test',
        'contrasena' => 'Clave123',
        'ninos' => [
            [
                'nombre' => 'Peque Prueba',
                'fecha_nacimiento' => '2020-01-01',
                'observaciones' => '<script>prueba</script>',
            ],
        ],
    ];
    $acceso = new AccesoFamilias($repositorio, $familias);
    $acceso->registrar('basico', $datos);
    $propios = $acceso->consultar('basico');
    $id = $propios['familia']['id'];
    $nino = $propios['familia']['ninos'][0]['id'];
    comprobar(count($propios['sesiones']) === 0, 'Registro familiar sin entrada automática');
    comprobar(!isset($propios['cuentas_familia']), 'El área familiar no expone contraseñas');
    comprobar(
        $repositorio->consultar('profesional') === $profesionalAntes,
        'Aislamiento entre planes',
    );
    rechazar(fn() => $acceso->registrar('basico', $datos), 'Correo duplicado');
    $repositorio->transaccion(
        'basico',
        fn(array &$e) => $sesiones->iniciar($e, [
            'familia_id' => $id,
            'nino_id' => $nino,
            'minutos' => '60',
        ]),
    );
    $sesion = $acceso->consultar('basico')['sesiones'][0];
    comprobar(
        $sesion['minutos'] === 60 && !isset($sesion['importe']),
        'La familia ve su sesión sin información de otras familias',
    );
    rechazar(
        fn() => $repositorio->transaccion(
            'basico',
            fn(array &$e) => $sesiones->iniciar($e, [
                'familia_id' => $id,
                'nino_id' => $nino,
                'minutos' => '60',
            ]),
        ),
        'Entrada duplicada',
    );
    $acceso->solicitarTiempo('basico', ['sesion_id' => $sesion['id']]);
    rechazar(
        fn() => $acceso->solicitarTiempo('basico', ['sesion_id' => $sesion['id']]),
        'Solicitud pendiente duplicada',
    );
    rechazar(fn() => $acceso->solicitarTiempo('basico', ['sesion_id' => 's1']), 'Sesiones ajenas');
    $solicitud = $acceso->consultar('basico')['solicitudes'][0];
    $repositorio->transaccion(
        'basico',
        fn(array &$e) => $sesiones->resolverSolicitud(
            $e,
            ['id' => $solicitud['id'], 'decision' => 'aprobada'],
            ['nombre' => 'Andrea'],
        ),
    );
    comprobar(
        $acceso->consultar('basico')['sesiones'][0]['minutos'] === 75,
        'Ampliación aprobada de 15 minutos',
    );
    $acceso->solicitarTiempo('basico', ['sesion_id' => $sesion['id']]);
    $repositorio->transaccion(
        'basico',
        fn(array &$e) => $sesiones->finalizar($e, ['id' => $sesion['id']], 'basico'),
    );
    $propios = $acceso->consultar('basico');
    comprobar((bool) $propios['sesiones'][0]['salida'], 'Salida real registrada');
    comprobar(
        $propios['solicitudes'][1]['estado'] === 'cancelada',
        'Salida cancela solicitudes pendientes',
    );
    $acceso->salir('basico');
    rechazar(fn() => $acceso->consultar('basico'), 'Acceso sin sesión');
    $acceso->entrar('basico', $datos);
    comprobar(
        $acceso->consultar('basico')['familia']['id'] === $id,
        'Inicio de sesión con contraseña protegida',
    );
    for ($i = 0; $i < 5; $i++) {
        rechazar(
            fn() => $acceso->entrar('basico', [
                'correo' => 'fallo@example.test',
                'contrasena' => 'incorrecta',
            ]),
            'Intento fallido',
        );
    }
    try {
        $acceso->entrar('basico', ['correo' => 'fallo@example.test', 'contrasena' => 'incorrecta']);
    } catch (ErrorHttp $error) {
        comprobar($error->estado === 429, 'Bloqueo temporal por intentos');
    }
    $e = (new DatosEjemplo())->crear('profesional');
    $e['sesiones'] = [];
    $e['pedidos'] = [];
    $e['conceptos'] = [];
    $e['cobros'] = [];
    foreach ($e['mesas'] as &$mesa) {
        $mesa['familia_id'] = null;
    }
    unset($mesa);
    $familia = $e['familias'][0];
    $mesaId = $e['mesas'][0]['id'];
    $mesas->asignar($e, ['id' => $mesaId, 'familia_id' => $familia['id']]);
    rechazar(
        fn() => $mesas->asignar($e, ['id' => $e['mesas'][1]['id'], 'familia_id' => $familia['id']]),
        'Familia en dos mesas',
    );
    $producto = $e['productos'][0];
    $pedidos->crear($e, [
        'mesa_id' => $mesaId,
        'cantidades' => [$producto['id'] => '2'],
        'precio' => '0',
    ]);
    comprobar(
        Estado::saldo($e, $familia['id']) === 2 * $producto['precio'],
        'El servidor usa el precio del catálogo',
    );
    rechazar(
        fn() => $cuentas->cobrar(
            $e,
            ['familia_id' => $familia['id'], 'metodo' => 'tarjeta'],
            ['nombre' => 'Andrea'],
        ),
        'Cobro con pedido pendiente',
    );
    rechazar(fn() => $mesas->liberar($e, ['id' => $mesaId]), 'Liberación con deuda');
    foreach (range(1, 3) as $_) {
        $pedidos->avanzar($e, ['id' => $e['pedidos'][0]['id']]);
    }
    comprobar($e['pedidos'][0]['estado'] === 'servido', 'Flujo de pedidos completo');
    $sesiones->iniciar($e, [
        'familia_id' => $familia['id'],
        'nino_id' => $familia['ninos'][0]['id'],
        'minutos' => '60',
    ]);
    rechazar(
        fn() => $cuentas->cobrar(
            $e,
            ['familia_id' => $familia['id'], 'metodo' => 'tarjeta'],
            ['nombre' => 'Andrea'],
        ),
        'Cobro con niño jugando',
    );
    $sesiones->finalizar($e, ['id' => $e['sesiones'][0]['id']], 'profesional');
    comprobar(
        Estado::saldo($e, $familia['id']) === 2 * $producto['precio'] + 600,
        'Cuenta conjunta de juego y consumiciones',
    );
    $total = Estado::saldo($e, $familia['id']);
    $cuentas->cobrar(
        $e,
        [
            'familia_id' => $familia['id'],
            'modalidad' => 'partes',
            'partes' => '3',
            'metodo' => 'tarjeta',
        ],
        ['nombre' => 'Andrea'],
    );
    comprobar(
        Estado::saldo($e, $familia['id']) === $total - (int) ceil($total / 3),
        'División por partes con céntimos',
    );
    comprobar(
        $e['mesas'][0]['familia_id'] === $familia['id'],
        'El pago parcial mantiene ocupada la mesa',
    );
    rechazar(
        fn() => $cuentas->cobrar(
            $e,
            [
                'familia_id' => $familia['id'],
                'modalidad' => 'importe',
                'importe' => '99999',
                'metodo' => 'efectivo',
            ],
            ['nombre' => 'Andrea'],
        ),
        'No se puede cobrar por encima del saldo',
    );
    $cuentas->cobrar(
        $e,
        ['familia_id' => $familia['id'], 'metodo' => 'efectivo'],
        ['nombre' => 'Andrea'],
    );
    comprobar(Estado::saldo($e, $familia['id']) === 0, 'Saldo liquidado');
    comprobar($e['mesas'][0]['familia_id'] === null, 'Mesa liberada automáticamente tras liquidar');
    $mesas->prepararQr($e);
    comprobar(strlen($e['mesas'][0]['qr']) === 48, 'QR con identificador aleatorio');
    $mesas->crear($e, ['numero' => '99', 'plazas' => '6']);
    $nuevaMesa = end($e['mesas']);
    rechazar(
        fn() => $mesas->crear($e, ['numero' => '99', 'plazas' => '4']),
        'Número de mesa duplicado',
    );
    $mesas->eliminar($e, ['id' => $nuevaMesa['id']]);
    comprobar(
        end($e['mesas'])['retirada'] && end($e['mesas'])['qr'] === null,
        'Retirar mesa desactiva QR y conserva historia',
    );
    $reservas = new \Playlandia\Services\ServicioReservas();
    $datosReserva = [
        'nombre' => 'Celebración',
        'telefono' => '600123456',
        'personas' => '12',
        'inicio' => (new DateTimeImmutable('+2 days'))->format('Y-m-d') . 'T16:00',
        'fin' => (new DateTimeImmutable('+2 days'))->format('Y-m-d') . 'T18:00',
    ];
    $reservas->crear($e, $datosReserva);
    rechazar(fn() => $reservas->crear($e, $datosReserva), 'No se solapan reservas del local');
    rechazar(
        fn() => $reservas->crear(
            $e,
            array_replace($datosReserva, ['fin' => $datosReserva['inicio']]),
        ),
        'Fin posterior al inicio',
    );
    $reservas->resolver($e, ['id' => end($e['reservas'])['id'], 'estado' => 'cancelada']);
    $reservas->crear($e, $datosReserva);
    comprobar(count($e['reservas']) === 2, 'Cancelar permite volver a reservar el horario');
    $sesionAforo = $e['sesiones'][0];
    $sesionAforo['salida'] = null;
    $e['sesiones'] = array_fill(0, 25, $sesionAforo);
    rechazar(
        fn() => $sesiones->iniciar($e, [
            'familia_id' => $familia['id'],
            'nino_id' => $familia['ninos'][0]['id'],
            'minutos' => '60',
        ]),
        'Aforo máximo 25',
    );
    $antes = $repositorio->consultar('basico');
    rechazar(
        fn() => $repositorio->transaccion('basico', function (array &$e): void {
            $e['familias'] = [];
            throw new ErrorHttp('Revertir');
        }),
        'Operación fallida',
    );
    comprobar(
        $repositorio->consultar('basico') === $antes,
        'Una operación fallida no guarda cambios',
    );
    $permisos = new AccesoPersonal($repositorio, 'demo');
    rechazar(
        fn() => $permisos->comprobarPermisos(['rol' => 'empleado'], true),
        'Empleado sin administración',
    );
    rechazar(fn() => $permisos->comprobarPlan('basico', true), 'Básico sin módulos profesionales');
    rechazar(fn() => Sesion::comprobarToken(['_token' => 'inventado']), 'Protección CSRF');
    $e = $repositorio->consultar('basico');
    $responsable = array_values(
        array_filter($e['personal'], fn($p) => $p['rol'] === 'responsable'),
    )[0];
    $e['personal'] = [$responsable];
    rechazar(
        fn() => (new ServicioPersonal())->guardar($e, [
            'id' => $responsable['id'],
            'nombre' => $responsable['nombre'],
            'correo' => $responsable['correo'],
            'rol' => 'empleado',
            'activo' => '1',
        ]),
        'Último responsable activo',
    );
    $reabierto = new Playlandia\Repositories\RepositorioJson(
        $temporal . '/data',
        new DatosEjemplo(),
    );
    foreach (['basico', 'profesional'] as $plan) {
        comprobar(
            $reabierto->consultar($plan) === $repositorio->consultar($plan),
            'Las familias, sesiones y cuentas persisten al reabrir el repositorio de ' . $plan,
        );
    }
    echo "Correcto: $comprobaciones comprobaciones de reglas y compatibilidad.\n";
} finally {
    session_write_close();
    // Solo se limpia la carpeta temporal creada por esta misma ejecución.
    $iterador = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($temporal, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );
    foreach ($iterador as $archivo) {
        $archivo->isDir() ? rmdir($archivo->getPathname()) : unlink($archivo->getPathname());
    }
    rmdir($temporal);
}
