<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Services\ServicioMesas;

final class ControladorMesas extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $this->acceso->comprobarPlan($plan, true);
        $this->acceso->identificador($plan);
        $this->repositorio->transaccion(
            $plan,
            fn(array &$e) => (new ServicioMesas())->prepararQr($e),
        );
        $datos = $this->datos($plan, 'mesas', 'Mesas', profesional: true);
        $datos['estado']['mesas'] = array_values(
            array_filter($datos['estado']['mesas'], fn($m) => empty($m['retirada'])),
        );
        $datos['filtro'] = (string) ($_GET['estado'] ?? 'todas');
        $this->vistas->mostrar('staff/mesas', $datos);
    }

    public function crear(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$e, array $d) => (new ServicioMesas())->crear($e, $d),
            url($plan . '/mesas'),
            true,
            true,
        );
    }

    public function eliminar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$e, array $d) => (new ServicioMesas())->eliminar($e, $d),
            url($plan . '/mesas'),
            true,
            true,
        );
    }

    public function asignar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioMesas())->asignar(
                $estado,
                $datos,
            ),
            url($plan . '/mesas'),
            profesional: true,
        );
    }

    public function liberar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioMesas())->liberar(
                $estado,
                $datos,
            ),
            url($plan . '/mesas'),
            profesional: true,
        );
    }
}
