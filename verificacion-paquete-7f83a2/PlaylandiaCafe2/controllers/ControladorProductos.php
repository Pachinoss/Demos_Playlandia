<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\{ConsultasPanel, Registros};
use Playlandia\Services\ServicioProductos;

final class ControladorProductos extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, 'productos', 'Productos', true, true);
        $datos['busqueda'] = (string) ($_GET['buscar'] ?? '');
        $consultas = new ConsultasPanel();
        $datos['productos'] = array_filter(
            $datos['estado']['productos'],
            fn(array $producto): bool => $consultas->coincide(
                $producto['nombre'] . ' ' . $producto['categoria'],
                $datos['busqueda'],
            ),
        );
        $datos['editar'] = isset($_GET['editar'])
            ? Registros::buscar($datos['estado']['productos'], (string) $_GET['editar'])
            : null;
        $this->vistas->mostrar('staff/productos', $datos);
    }

    public function guardar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioProductos())->guardar(
                $estado,
                $datos,
            ),
            url($plan . '/productos'),
            true,
            true,
        );
    }
}
