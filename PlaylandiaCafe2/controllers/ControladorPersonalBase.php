<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\{Estado, Registros};
use Playlandia\Core\{Renderizador, Respuesta};
use Playlandia\Repositories\RepositorioEstado;
use Playlandia\Services\AccesoPersonal;

abstract class ControladorPersonalBase
{
    public function __construct(
        protected RepositorioEstado $repositorio,
        protected AccesoPersonal $acceso,
        protected Renderizador $vistas,
    ) {}

    protected function datos(
        string $plan,
        string $actual,
        string $titulo,
        bool $soloResponsable = false,
        bool $profesional = false,
    ): array {
        $this->acceso->comprobarPlan($plan, $profesional);
        $id = $this->acceso->identificador($plan);
        $estado = $this->repositorio->consultar($plan);
        $usuario = Estado::usuario($estado, $id);
        $this->acceso->comprobarPermisos($usuario, $soloResponsable);
        $estado = Estado::sinCredenciales($estado);
        if ($usuario['rol'] !== 'responsable') {
            unset($estado['personal']);
        }
        if ($plan === 'basico') {
            foreach (['mesas', 'productos', 'pedidos', 'conceptos', 'cobros'] as $campo) {
                unset($estado[$campo]);
            }
        }
        return compact('plan', 'actual', 'titulo', 'estado', 'usuario');
    }

    protected function modificar(
        string $plan,
        callable $accion,
        string $destino,
        bool $soloResponsable = false,
        bool $profesional = false,
    ): void {
        $this->acceso->comprobarPlan($plan, $profesional);
        $id = $this->acceso->identificador($plan);
        Respuesta::operacion(
            function () use ($plan, $accion, $id, $soloResponsable): string {
                return $this->repositorio->transaccion($plan, function (array &$estado) use (
                    $accion,
                    $id,
                    $soloResponsable,
                ): string {
                    $usuario = Estado::usuario($estado, $id);
                    $this->acceso->comprobarPermisos($usuario, $soloResponsable);
                    $mensaje = $accion($estado, $_POST, $usuario);
                    Estado::usuario($estado, $id);
                    Registros::actividad($estado, $mensaje);
                    return $mensaje;
                });
            },
            $destino,
            'Cambios guardados.',
        );
    }
}
