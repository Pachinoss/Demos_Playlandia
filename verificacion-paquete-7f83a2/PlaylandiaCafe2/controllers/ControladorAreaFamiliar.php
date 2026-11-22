<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Core\{Renderizador, Respuesta};
use Playlandia\Services\AccesoFamilias;

final class ControladorAreaFamiliar
{
    public function __construct(private AccesoFamilias $acceso, private Renderizador $vistas) {}

    public function mostrar(string $plan): void
    {
        $datos = ['plan' => $plan, 'titulo' => 'Espacio de familias'];
        if (!$this->acceso->tieneSesion($plan)) {
            if (isset($_GET['fragmento'])) {
                throw new \Playlandia\Core\ErrorHttp(
                    'Tu sesión ha terminado. Recarga la página para volver a entrar.',
                    401,
                );
            }
            $datos['registrar'] = isset($_GET['registro']);
            $this->vistas->mostrar('family/acceso', $datos, 'familia');
            return;
        }
        $datos = array_replace($datos, $this->acceso->consultar($plan));
        $datos = array_replace(
            $datos,
            (new \Playlandia\Models\ConsultaFamilia())->preparar($datos),
        );
        $vista = isset($_GET['fragmento']) ? 'family/cuenta-contenido' : 'family/cuenta';
        $this->vistas->mostrar($vista, $datos, isset($_GET['fragmento']) ? null : 'familia');
    }

    public function registrar(string $plan): void
    {
        Respuesta::operacion(
            fn() => $this->acceso->registrar($plan, $_POST),
            url($plan . '/familia'),
            '¡Bienvenidos! El personal ya puede ver vuestra ficha.',
        );
    }

    public function entrar(string $plan): void
    {
        Respuesta::operacion(
            fn() => $this->acceso->entrar($plan, $_POST),
            url($plan . '/familia'),
            'Bienvenidos de nuevo.',
        );
    }

    public function salir(string $plan): void
    {
        Respuesta::operacion(
            fn() => $this->acceso->salir($plan),
            url($plan . '/familia'),
            'Sesión cerrada.',
        );
    }

    public function solicitar(string $plan): void
    {
        Respuesta::operacion(
            fn() => $this->acceso->solicitarTiempo($plan, $_POST),
            url($plan . '/familia'),
            'Petición registrada. El personal revisará tu solicitud.',
        );
    }
}
