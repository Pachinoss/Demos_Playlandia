<?php
declare(strict_types=1);
namespace Playlandia\Controllers;
use Playlandia\Services\ServicioReservas;

final class ControladorReservas extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $this->vistas->mostrar(
            'staff/reservas',
            $this->datos($plan, 'reservas', 'Reservas del local'),
        );
    }
    public function resolver(string $plan): void
    {
        $this->modificar(
            $plan,
            fn(array &$e, array $d) => (new ServicioReservas())->resolver($e, $d),
            url($plan . '/reservas'),
        );
    }
}
