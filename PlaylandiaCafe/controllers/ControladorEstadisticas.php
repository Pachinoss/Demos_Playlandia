<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\ConsultasPanel;
use Playlandia\Core\DescargaCsv;

final class ControladorEstadisticas extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, 'estadisticas', 'Estadísticas', true, true);
        $datos['periodo'] = in_array((int) ($_GET['periodo'] ?? 7), [1, 7, 30], true)
            ? (int) ($_GET['periodo'] ?? 7)
            : 7;
        $datos['estadisticas'] = (new ConsultasPanel())->estadisticas(
            $datos['estado'],
            $datos['periodo'],
        );
        if (isset($_GET['exportar'])) {
            $filas = array_map(
                fn(array $dia): array => [
                    $dia['fecha'],
                    number_format($dia['importe'] / 100, 2, '.', ''),
                    $dia['visitas'],
                ],
                $datos['estadisticas']['dias'],
            );
            DescargaCsv::enviar(
                'playlandia-estadisticas.csv',
                ['Fecha', 'Cobrado EUR', 'Visitas'],
                $filas,
            );
            return;
        }
        $this->vistas->mostrar('staff/estadisticas', $datos);
    }
}
