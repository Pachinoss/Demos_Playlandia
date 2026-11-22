<?php
declare(strict_types=1);
namespace Playlandia\Core;

use PDO;
use Playlandia\Controllers;
use Playlandia\Repositories\{
    AdaptadorEstado,
    DatosEjemplo,
    RepositorioEstado,
    RepositorioJson,
    RepositorioMysql,
};
use Playlandia\Services\{AccesoFamilias, AccesoPersonal, ServicioFamilias};

final class Aplicacion
{
    private ?RepositorioEstado $repositorio = null;
    private Renderizador $vistas;

    public function __construct(private array $configuracion)
    {
        Sesion::iniciar($configuracion['carpeta_sesiones']);
        $this->vistas = new Renderizador();
    }

    public function repositorio(): RepositorioEstado
    {
        if ($this->repositorio) {
            return $this->repositorio;
        }
        $ejemplos = new DatosEjemplo();
        if ($this->configuracion['almacen'] === 'json') {
            $this->repositorio = new RepositorioJson(
                $this->configuracion['carpeta_datos'],
                $ejemplos,
            );
        } elseif ($this->configuracion['almacen'] === 'mysql') {
            $conexion = new PDO(
                $this->configuracion['conexion_mysql'],
                $this->configuracion['usuario_mysql'],
                $this->configuracion['contrasena_mysql'],
            );
            $this->repositorio = new RepositorioMysql($conexion, new AdaptadorEstado());
        } else {
            throw new \RuntimeException('El almacenamiento configurado no es válido.');
        }
        return $this->repositorio;
    }

    public function atender(string $ruta, string $metodo): void
    {
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
        try {
            if ($ruta === '/' && $metodo === 'GET') {
                $this->vistas->mostrar('inicio', ['titulo' => 'Playlandia Café'], 'publico');
                return;
            }
            if ($ruta === '/salud' && $metodo === 'GET') {
                Respuesta::json(['correcto' => true, 'almacen' => $this->configuracion['almacen']]);
                return;
            }
            if (
                !preg_match(
                    '#^/(basico|profesional)(?:/(.*))?$#',
                    rtrim($ruta, '/'),
                    $coincidencias,
                )
            ) {
                throw new ErrorHttp('Página no encontrada.', 404);
            }
            $plan = $coincidencias[1];
            $seccion = $coincidencias[2] ?? '';
            $repositorio = $this->repositorio();
            $rutasPublicas = ['GET reserva' => 'reserva', 'POST reserva' => 'reservar', 'GET carta' => 'carta', 'POST carta/pedir' => 'pedir'];
            if (isset($rutasPublicas[$metodo . ' ' . $seccion])) {
                $controlador = new Controllers\ControladorPublico($repositorio, $this->vistas);
                $controlador->{$rutasPublicas[$metodo . ' ' . $seccion]}($plan);
                return;
            }
            if ($seccion === 'familia' || str_starts_with($seccion, 'familia/')) {
                $controlador = new Controllers\ControladorAreaFamiliar(
                    new AccesoFamilias($repositorio, new ServicioFamilias()),
                    $this->vistas,
                );
                $rutas = [
                    'GET familia' => 'mostrar',
                    'POST familia/registro' => 'registrar',
                    'POST familia/acceso' => 'entrar',
                    'POST familia/salir' => 'salir',
                    'POST familia/ampliacion' => 'solicitar',
                ];
                $accion = $rutas[$metodo . ' ' . $seccion] ?? null;
                if (!$accion) {
                    throw new ErrorHttp('Página no encontrada.', 404);
                }
                $controlador->$accion($plan);
                return;
            }
            $rutas = [
                'GET notificaciones' => [Controllers\ControladorNotificaciones::class, 'mostrar'],
                'GET reservas' => [Controllers\ControladorReservas::class, 'mostrar'],
                'POST reservas/resolver' => [Controllers\ControladorReservas::class, 'resolver'],
                'POST mesas/crear' => [Controllers\ControladorMesas::class, 'crear'],
                'POST mesas/eliminar' => [Controllers\ControladorMesas::class, 'eliminar'],
                'POST administracion/sonido' => [Controllers\ControladorEquipo::class, 'sonido'],
                'GET ' => [Controllers\ControladorResumen::class, 'mostrar'],
                'GET familias' => [Controllers\ControladorFamilias::class, 'mostrar'],
                'POST familias/guardar' => [Controllers\ControladorFamilias::class, 'guardar'],
                'GET sesiones' => [Controllers\ControladorSesiones::class, 'mostrar'],
                'POST sesiones/entrada' => [Controllers\ControladorSesiones::class, 'iniciar'],
                'POST sesiones/ampliar' => [Controllers\ControladorSesiones::class, 'ampliar'],
                'POST sesiones/salida' => [Controllers\ControladorSesiones::class, 'finalizar'],
                'POST sesiones/solicitudes' => [
                    Controllers\ControladorSesiones::class,
                    'resolver',
                ],
                'GET historial' => [Controllers\ControladorHistorial::class, 'mostrar'],
                'GET mesas' => [Controllers\ControladorMesas::class, 'mostrar'],
                'POST mesas/asignar' => [Controllers\ControladorMesas::class, 'asignar'],
                'POST mesas/liberar' => [Controllers\ControladorMesas::class, 'liberar'],
                'GET productos' => [Controllers\ControladorProductos::class, 'mostrar'],
                'POST productos/guardar' => [Controllers\ControladorProductos::class, 'guardar'],
                'GET pedidos' => [Controllers\ControladorPedidos::class, 'mostrar'],
                'POST pedidos/crear' => [Controllers\ControladorPedidos::class, 'crear'],
                'POST pedidos/avanzar' => [Controllers\ControladorPedidos::class, 'avanzar'],
                'GET cuentas' => [Controllers\ControladorCuentas::class, 'mostrar'],
                'POST cuentas/cobrar' => [Controllers\ControladorCuentas::class, 'cobrar'],
                'GET estadisticas' => [Controllers\ControladorEstadisticas::class, 'mostrar'],
                'GET administracion' => [Controllers\ControladorEquipo::class, 'mostrar'],
                'POST administracion/guardar' => [
                    Controllers\ControladorEquipo::class,
                    'guardar',
                ],
                'POST personal/rol' => [Controllers\ControladorEquipo::class, 'cambiarRol'],
            ];
            $destino = $rutas[$metodo . ' ' . $seccion] ?? null;
            if (!$destino) {
                throw new ErrorHttp('Página no encontrada.', 404);
            }
            [$clase, $accion] = $destino;
            $acceso = new AccesoPersonal($repositorio, $this->configuracion['entorno']);
            $controlador = new $clase($repositorio, $acceso, $this->vistas);
            $controlador->$accion($plan);
        } catch (ErrorHttp $error) {
            $this->mostrarError($error->getMessage(), $error->estado);
        } catch (\Throwable $error) {
            error_log('Playlandia MVC: ' . $error->getMessage());
            $this->mostrarError(
                'No se pudo completar la operación. Revisa la configuración del almacenamiento o inténtalo de nuevo.',
                500,
            );
        }
    }

    private function mostrarError(string $mensaje, int $codigo): void
    {
        if (Respuesta::quiereJson()) {
            Respuesta::json(['correcto' => false, 'mensaje' => $mensaje], $codigo);
            return;
        }
        http_response_code($codigo);
        $this->vistas->mostrar(
            'error',
            ['titulo' => 'Revisemos este paso', 'mensaje' => $mensaje, 'codigo' => $codigo],
            'publico',
        );
    }
}
