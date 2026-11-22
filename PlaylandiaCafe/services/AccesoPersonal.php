<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\Estado;
use Playlandia\Core\ErrorHttp;
use Playlandia\Repositories\RepositorioEstado;

final class AccesoPersonal
{
    public function __construct(private RepositorioEstado $repositorio, private string $entorno) {}

    public function identificador(string $plan): string
    {
        if (!isset($_SESSION['personal'][$plan])) {
            $this->cambiarRol($plan, 'responsable');
        }
        return $_SESSION['personal'][$plan];
    }

    public function cambiarRol(string $plan, string $rol): void
    {
        if ($this->entorno !== 'demo') {
            throw new ErrorHttp(
                'El acceso rápido del personal solo está disponible en las demos.',
                403,
            );
        }
        if (!in_array($rol, ['responsable', 'empleado'], true)) {
            throw new ErrorHttp('Selecciona un rol válido.');
        }
        $estado = $this->repositorio->consultar($plan);
        foreach ($estado['personal'] as $persona) {
            if ($persona['rol'] === $rol && $persona['activo']) {
                session_regenerate_id(true);
                $_SESSION['personal'][$plan] = $persona['id'];
                return;
            }
        }
        throw new ErrorHttp('No hay ninguna persona activa con ese rol.');
    }

    public function comprobarPermisos(array $usuario, bool $soloResponsable): void
    {
        if ($soloResponsable && $usuario['rol'] !== 'responsable') {
            throw new ErrorHttp('Esta sección es solo para responsables.', 403);
        }
    }

    public function comprobarPlan(string $plan, bool $profesional): void
    {
        if ($profesional && $plan !== 'profesional') {
            throw new ErrorHttp('Esta función pertenece al Plan Profesional.', 404);
        }
    }
}
