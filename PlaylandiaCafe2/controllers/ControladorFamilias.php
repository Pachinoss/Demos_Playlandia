<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\{ConsultasPanel, Registros};
use Playlandia\Services\ServicioFamilias;

final class ControladorFamilias extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, 'familias', 'Familias');
        $datos['busqueda'] = (string) ($_GET['buscar'] ?? '');
        $datos['familias'] = (new ConsultasPanel())->familias($datos['estado'], $datos['busqueda']);
        $datos['editar'] = isset($_GET['editar'])
            ? Registros::buscar($datos['estado']['familias'], (string) $_GET['editar'])
            : null;
        $this->vistas->mostrar('staff/familias', $datos);
    }

    public function guardar(string $plan): void
    {
        $this->modificar(
            $plan,
            function (array &$estado, array $datos): string {
                return (new ServicioFamilias())->guardar($estado, $datos);
            },
            url($plan . '/familias'),
        );
    }
}
