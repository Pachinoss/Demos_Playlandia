<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\{Estado, Registros};
use Playlandia\Core\{ErrorHttp, Validacion};

final class ServicioFamilias
{
    public function guardar(array &$estado, array $datos): string
    {
        $id = (string) ($datos['id'] ?? '');
        $anterior = $id !== '' ? Registros::buscar($estado['familias'], $id) : null;
        $telefono = Validacion::texto($datos, 'telefono', 'teléfono', 25);
        if (!preg_match('/^[+\d\s()-]{7,25}$/', $telefono)) {
            throw new ErrorHttp('Introduce un teléfono válido.');
        }
        $ninos = $datos['ninos'] ?? [];
        if (!is_array($ninos) || count($ninos) < 1 || count($ninos) > 15) {
            throw new ErrorHttp('Añade entre 1 y 15 niños.');
        }
        $fichas = [];
        foreach ($ninos as $nino) {
            if (!is_array($nino)) {
                throw new ErrorHttp('Los datos del niño no son válidos.');
            }
            $nacimiento = Validacion::texto($nino, 'fecha_nacimiento', 'fecha de nacimiento', 10);
            $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d', $nacimiento);
            if (
                !$fecha ||
                $fecha->format('Y-m-d') !== $nacimiento ||
                $nacimiento > gmdate('Y-m-d') ||
                $nacimiento < '2000-01-01'
            ) {
                throw new ErrorHttp('Revisa la fecha de nacimiento.');
            }
            $identificador = (string) ($nino['id'] ?? '');
            if (
                $identificador !== '' &&
                (!$anterior ||
                    !in_array($identificador, array_column($anterior['ninos'], 'id'), true))
            ) {
                throw new ErrorHttp('El niño no pertenece a esta familia.');
            }
            if (
                $identificador !== '' &&
                in_array($identificador, array_column($fichas, 'id'), true)
            ) {
                throw new ErrorHttp('Un niño no puede aparecer dos veces en la ficha.');
            }
            $fichas[] = [
                'id' => $identificador ?: Registros::identificador(),
                'nombre' => Validacion::texto($nino, 'nombre', 'nombre del niño', 60),
                'fecha_nacimiento' => $nacimiento,
                'observaciones' => mb_substr((string) ($nino['observaciones'] ?? ''), 0, 500),
            ];
        }
        foreach (Estado::sesionesActivas($estado, $id) as $sesion) {
            if (!in_array($sesion['nino_id'], array_column($fichas, 'id'), true)) {
                throw new ErrorHttp('No puedes quitar a un niño con sesión activa.');
            }
        }
        $familia = array_replace($anterior ?? [], [
            'id' => $id ?: Registros::identificador(),
            'nombre' => Validacion::texto($datos, 'nombre', 'nombre de la familia', 80),
            'responsable' => Validacion::texto($datos, 'responsable', 'adulto responsable', 100),
            'telefono' => $telefono,
            'ninos' => $fichas,
            'creado_en' => $anterior['creado_en'] ?? Registros::ahora(),
        ]);
        if ($anterior) {
            $estado['familias'][Registros::indice($estado['familias'], $id)] = $familia;
        } else {
            $estado['familias'][] = $familia;
        }
        return $familia['nombre'] . ' · ficha guardada';
    }
}
