<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\ConsultasPanel;
use Playlandia\Core\DescargaCsv;

final class ControladorHistorial extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, 'historial', 'Historial de visitas');
        $datos['busqueda'] = (string) ($_GET['buscar'] ?? '');
        $datos['dia'] = (string) ($_GET['dia'] ?? '');
        $datos['visitas'] = (new ConsultasPanel())->historial(
            $datos['estado'],
            $datos['busqueda'],
            $datos['dia'],
        );
        if (isset($_GET['exportar'])) {
            $cabecera = ['Niño', 'Familia', 'Entrada', 'Salida', 'Minutos'];
            if ($plan === 'profesional') {
                $cabecera[] = 'Importe EUR';
            }
            $filas = [];
            foreach ($datos['visitas'] as $visita) {
                $fila = [
                    $visita['nino_nombre'],
                    $visita['familia_nombre'],
                    fecha($visita['entrada']) . ' ' . hora($visita['entrada']),
                    fecha($visita['salida']) . ' ' . hora($visita['salida']),
                    $visita['duracion'],
                ];
                if ($plan === 'profesional') {
                    $fila[] = number_format($visita['importe'] / 100, 2, '.', '');
                }
                $filas[] = $fila;
            }
            DescargaCsv::enviar('playlandia-visitas.csv', $cabecera, $filas);
            return;
        }
        $this->vistas->mostrar('staff/historial', $datos);
    }
}
