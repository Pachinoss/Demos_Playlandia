<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\Registros;
use Playlandia\Core\{ErrorHttp, Validacion};

final class ServicioPersonal
{
    public function guardar(array &$estado, array $datos): string
    {
        $id = (string) ($datos['id'] ?? '');
        $correo = Validacion::correo($datos);
        $rol = $datos['rol'] ?? '';
        if (!in_array($rol, ['responsable', 'empleado'], true)) {
            throw new ErrorHttp('Selecciona un rol válido.');
        }
        foreach ($estado['personal'] as $persona) {
            if ($persona['id'] !== $id && strtolower($persona['correo']) === $correo) {
                throw new ErrorHttp('Este correo ya está registrado.');
            }
        }
        $persona = [
            'id' => $id ?: Registros::identificador(),
            'nombre' => Validacion::texto($datos, 'nombre', 'nombre', 80),
            'correo' => $correo,
            'rol' => $rol,
            'activo' => isset($datos['activo']) && $datos['activo'] !== '0',
        ];
        if ($id !== '') {
            $estado['personal'][Registros::indice($estado['personal'], $id)] = $persona;
        } else {
            $estado['personal'][] = $persona;
        }
        if (
            !array_filter(
                $estado['personal'],
                fn(array $persona): bool => $persona['activo'] && $persona['rol'] === 'responsable',
            )
        ) {
            throw new ErrorHttp('Debe quedar al menos un responsable activo.');
        }
        return 'Equipo actualizado';
    }
}
