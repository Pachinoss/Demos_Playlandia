<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\ConsultasPanel;

final class ControladorResumen extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, '', 'Resumen');
        $consultas = new ConsultasPanel();
        $datos['resumen'] = $consultas->resumen($datos['estado']);
        $datos['sesiones'] = $consultas->sesiones($datos['estado']);
        usort($datos['sesiones'], fn(array $a, array $b): int => $a['restante'] <=> $b['restante']);
        if (isset($_GET['fragmento'])) {
            $this->vistas->mostrar('staff/resumen', $datos, null);
            return;
        }
        $this->vistas->mostrar('staff/resumen-contenedor', $datos);
    }
}
