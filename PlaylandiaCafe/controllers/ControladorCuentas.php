<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\Registros;
use Playlandia\Core\DescargaCsv;
use Playlandia\Services\ServicioCuentas;

final class ControladorCuentas extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, 'cuentas', 'Cuentas', profesional: true);
        $datos['pestana'] = (string) ($_GET['estado'] ?? 'abiertas');
        $datos['busqueda'] = (string) ($_GET['buscar'] ?? '');
        $datos['familiaSeleccionada'] = isset($_GET['familia'])
            ? Registros::buscar($datos['estado']['familias'], (string) $_GET['familia'])
            : null;
        $datos['justificante'] = isset($_GET['justificante'])
            ? Registros::buscar($datos['estado']['cobros'], (string) $_GET['justificante'])
            : null;
        if (isset($_GET['exportar'])) {
            $filas = [];
            foreach ($datos['estado']['cobros'] as $cobro) {
                $filas[] = [
                    $cobro['id'],
                    fecha($cobro['creado_en']) . ' ' . hora($cobro['creado_en']),
                    Registros::buscar($datos['estado']['familias'], $cobro['familia_id'])['nombre'],
                    number_format($cobro['importe'] / 100, 2, '.', ''),
                    $cobro['metodo'],
                    $cobro['empleado_nombre'],
                ];
            }
            DescargaCsv::enviar(
                'playlandia-cobros.csv',
                ['Referencia', 'Fecha', 'Familia', 'Importe EUR', 'Método', 'Empleado'],
                $filas,
            );
            return;
        }
        $this->vistas->mostrar('staff/cuentas', $datos);
    }

    public function cobrar(string $plan): void
    {
        $partes = max(1, min(20, (int) ($_POST['partes'] ?? 2)) - 1);
        $destino = url(
            $plan .
                '/cuentas?' .
                http_build_query([
                    'familia' => (string) ($_POST['familia_id'] ?? ''),
                    'partes' => $partes,
                    'modalidad' => (string) ($_POST['modalidad'] ?? 'total'),
                    'metodo' => (string) ($_POST['metodo'] ?? 'tarjeta'),
                ]),
        );
        $this->modificar(
            $plan,
            fn(
                array &$estado,
                array $datos,
                array $usuario,
            ): string => (new ServicioCuentas())->cobrar($estado, $datos, $usuario),
            $destino,
            profesional: true,
        );
    }
}
