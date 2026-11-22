<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Services\ServicioPedidos;

final class ControladorPedidos extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, 'pedidos', 'Pedidos', profesional: true);
        $datos['pestana'] = (string) ($_GET['estado'] ?? 'activos');
        if (isset($_GET['fragmento'])) {
            $this->vistas->mostrar('staff/pedidos-lista', $datos, null);
            return;
        }
        $this->vistas->mostrar('staff/pedidos', $datos);
    }

    public function crear(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioPedidos())->crear(
                $estado,
                $datos,
            ),
            url($plan . '/pedidos'),
            profesional: true,
        );
    }

    public function avanzar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioPedidos())->avanzar(
                $estado,
                $datos,
            ),
            url($plan . '/pedidos'),
            profesional: true,
        );
    }
}
