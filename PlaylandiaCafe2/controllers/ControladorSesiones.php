<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\ConsultasPanel;
use Playlandia\Services\ServicioSesiones;

final class ControladorSesiones extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, 'sesiones', 'Sesiones infantiles');
        $datos['busqueda'] = (string) ($_GET['buscar'] ?? '');
        $datos['filtro'] = (string) ($_GET['estado'] ?? 'todas');
        $consultas = new ConsultasPanel();
        $datos['resumen'] = $consultas->resumen($datos['estado']);
        $datos['sesiones'] = $consultas->sesiones(
            $datos['estado'],
            $datos['busqueda'],
            $datos['filtro'] === 'avisos',
        );
        $datos['solicitudes'] = array_filter(
            $datos['estado']['solicitudes'] ?? [],
            fn(array $solicitud): bool => $solicitud['estado'] === 'pendiente',
        );
        if (isset($_GET['fragmento'])) {
            $this->vistas->mostrar('staff/sesiones-lista', $datos, null);
            return;
        }
        $this->vistas->mostrar('staff/sesiones', $datos);
    }

    public function iniciar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioSesiones())->iniciar(
                $estado,
                $datos,
            ),
            url($plan . '/sesiones'),
        );
    }

    public function ampliar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioSesiones())->ampliar(
                $estado,
                $datos,
            ),
            url($plan . '/sesiones'),
        );
    }

    public function finalizar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioSesiones())->finalizar(
                $estado,
                $datos,
                $plan,
            ),
            url($plan . '/sesiones'),
        );
    }

    public function resolver(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(
                array &$estado,
                array $datos,
                array $usuario,
            ): string => (new ServicioSesiones())->resolverSolicitud($estado, $datos, $usuario),
            url($plan . '/sesiones'),
        );
    }
}
