<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Models\Registros;
use Playlandia\Core\Respuesta;
use Playlandia\Services\ServicioPersonal;

final class ControladorEquipo extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, 'administracion', 'Administración', true);
        $datos['editar'] = isset($_GET['editar'])
            ? Registros::buscar($datos['estado']['personal'], (string) $_GET['editar'])
            : null;
        $this->vistas->mostrar('staff/equipo', $datos);
    }

    public function guardar(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$estado, array $datos): string => (new ServicioPersonal())->guardar(
                $estado,
                $datos,
            ),
            url($plan . '/administracion'),
            true,
        );
    }

    public function cambiarRol(string $plan): void
    {
        Respuesta::operacion(
            function () use ($plan): void {
                $this->acceso->cambiarRol($plan, (string) ($_POST['rol'] ?? ''));
            },
            url($plan),
            'Rol de demostración actualizado.',
        );
    }

    public function sonido(string $plan): void
    {
        $this->modificar(
            $plan,
            function (array &$e, array $d): string {
                $sonido = (string) ($d['sonido'] ?? '');
                if (
                    !preg_match('/^[a-z]+_[0-9]{3}\.ogg$/', $sonido) ||
                    !is_file(RAIZ_APLICACION . '/public/sonidos/kenney/Audio/' . $sonido)
                ) {
                    throw new \Playlandia\Core\ErrorHttp('Selecciona un sonido del paquete.');
                }
                $e['sonido_notificacion'] = $sonido;
                return 'Sonido de notificaciones actualizado';
            },
            url($plan . '/administracion'),
            true,
        );
    }
}
