<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\{Estado, Registros};
use Playlandia\Core\{ErrorHttp, Validacion};

final class ServicioSesiones
{
    public function iniciar(array &$estado, array $datos): string
    {
        $activas = Estado::sesionesActivas($estado);
        if (count($activas) >= 25) {
            throw new ErrorHttp('Aforo completo: máximo 25 niños.');
        }
        $familia = Registros::buscar($estado['familias'], (string) ($datos['familia_id'] ?? ''));
        $nino = Registros::buscar($familia['ninos'], (string) ($datos['nino_id'] ?? ''));
        foreach ($activas as $sesion) {
            if ($sesion['nino_id'] === $nino['id']) {
                throw new ErrorHttp('Este niño ya tiene una sesión activa.');
            }
        }
        $estado['sesiones'][] = [
            'id' => Registros::identificador(),
            'familia_id' => $familia['id'],
            'nino_id' => $nino['id'],
            'nino_nombre' => $nino['nombre'],
            'entrada' => Registros::ahora(),
            'minutos' => Validacion::entero($datos, 'minutos', 15, 240, 'el tiempo de juego'),
            'salida' => null,
            'importe' => 0,
        ];
        return $nino['nombre'] . ' ha entrado a jugar';
    }

    public function ampliar(array &$estado, array $datos): string
    {
        $indice = Registros::indice($estado['sesiones'], (string) ($datos['id'] ?? ''));
        $sesion = $estado['sesiones'][$indice];
        if ($sesion['salida']) {
            throw new ErrorHttp('La sesión ya ha finalizado.');
        }
        if ($sesion['minutos'] + 15 > 480) {
            throw new ErrorHttp('Duración máxima alcanzada.');
        }
        $estado['sesiones'][$indice]['minutos'] += 15;
        return $sesion['nino_nombre'] . ' · 15 minutos más';
    }

    public function finalizar(array &$estado, array $datos, string $plan): string
    {
        $indice = Registros::indice($estado['sesiones'], (string) ($datos['id'] ?? ''));
        $sesion = $estado['sesiones'][$indice];
        if ($sesion['salida']) {
            throw new ErrorHttp('La sesión ya ha finalizado.');
        }
        $sesion['salida'] = Registros::ahora();
        // Se conserva la tarifa y el cálculo de la demo original: bloque iniciado de 30 minutos.
        $sesion['importe'] =
            max(1, (int) ceil((time() - strtotime($sesion['entrada'])) / 1800)) * 600;
        $estado['sesiones'][$indice] = $sesion;
        foreach ($estado['solicitudes'] ?? [] as $posicion => $solicitud) {
            if ($solicitud['sesion_id'] === $sesion['id'] && $solicitud['estado'] === 'pendiente') {
                $estado['solicitudes'][$posicion]['estado'] = 'cancelada';
                $estado['solicitudes'][$posicion]['resuelta_en'] = Registros::ahora();
            }
        }
        if ($plan === 'profesional') {
            $estado['conceptos'][] = [
                'id' => Registros::identificador(),
                'familia_id' => $sesion['familia_id'],
                'descripcion' => 'Juego · ' . $sesion['nino_nombre'],
                'importe' => $sesion['importe'],
                'cantidad' => 1,
                'sesion_id' => $sesion['id'],
                'creado_en' => Registros::ahora(),
            ];
        }
        return $sesion['nino_nombre'] . ' · salida registrada';
    }

    public function resolverSolicitud(array &$estado, array $datos, array $usuario): string
    {
        $indice = Registros::indice($estado['solicitudes'] ?? [], (string) ($datos['id'] ?? ''));
        $solicitud = $estado['solicitudes'][$indice];
        if ($solicitud['estado'] !== 'pendiente') {
            throw new ErrorHttp('Esta solicitud ya se ha revisado.');
        }
        $decision = $datos['decision'] ?? '';
        if (!in_array($decision, ['aprobada', 'rechazada'], true)) {
            throw new ErrorHttp('Selecciona aprobar o rechazar.');
        }
        if ($decision === 'aprobada') {
            $this->ampliar($estado, ['id' => $solicitud['sesion_id']]);
        }
        $estado['solicitudes'][$indice]['estado'] = $decision;
        $estado['solicitudes'][$indice]['resuelta_en'] = Registros::ahora();
        $estado['solicitudes'][$indice]['empleado_nombre'] = $usuario['nombre'];
        return $solicitud['nino_nombre'] . ' · solicitud ' . $decision;
    }
}
