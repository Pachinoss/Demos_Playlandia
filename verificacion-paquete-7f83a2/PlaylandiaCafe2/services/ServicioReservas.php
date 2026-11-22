<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Core\{ErrorHttp, Validacion};
use Playlandia\Models\Registros;

final class ServicioReservas
{
    public function crear(array &$estado, array $datos): string
    {
        $inicio = $this->fecha((string) ($datos['inicio'] ?? ''));
        $fin = $this->fecha((string) ($datos['fin'] ?? ''));
        if (
            $inicio <= new \DateTimeImmutable() ||
            $fin <= $inicio ||
            $fin->getTimestamp() - $inicio->getTimestamp() > 43200
        ) {
            throw new ErrorHttp(
                'Elige un horario futuro de hasta 12 horas, con fin posterior al inicio.',
            );
        }
        foreach ($estado['reservas'] ?? [] as $reserva) {
            if (
                $reserva['estado'] !== 'cancelada' &&
                strtotime($reserva['inicio']) < $fin->getTimestamp() &&
                strtotime($reserva['fin']) > $inicio->getTimestamp()
            ) {
                throw new ErrorHttp(
                    'El local ya tiene una reserva en ese horario. Elige otro tramo.',
                );
            }
        }
        $telefono = Validacion::texto($datos, 'telefono', 'teléfono', 25);
        if (!preg_match('/^[+\d\s()-]{7,25}$/', $telefono)) {
            throw new ErrorHttp('Introduce un teléfono válido.');
        }
        $estado['reservas'][] = [
            'id' => Registros::identificador(),
            'nombre' => Validacion::texto($datos, 'nombre', 'nombre de contacto', 100),
            'telefono' => $telefono,
            'inicio' => $inicio->format(DATE_ATOM),
            'fin' => $fin->format(DATE_ATOM),
            'personas' => Validacion::entero($datos, 'personas', 1, 60, 'el número de asistentes'),
            'nota' => mb_substr((string) ($datos['nota'] ?? ''), 0, 500),
            'estado' => 'pendiente',
            'creado_en' => Registros::ahora(),
        ];
        return 'Solicitud de reserva enviada. El personal confirmará contigo los detalles.';
    }

    public function resolver(array &$estado, array $datos): string
    {
        $i = Registros::indice($estado['reservas'] ?? [], (string) ($datos['id'] ?? ''));
        $decision = $datos['estado'] ?? '';
        if (!in_array($decision, ['confirmada', 'cancelada'], true)) {
            throw new ErrorHttp('Selecciona un estado válido.');
        }
        if ($estado['reservas'][$i]['estado'] !== 'pendiente' && $decision === 'confirmada') {
            throw new ErrorHttp('La reserva ya se ha resuelto.');
        }
        $estado['reservas'][$i]['estado'] = $decision;
        return 'Reserva ' . $decision;
    }

    private function fecha(string $valor): \DateTimeImmutable
    {
        $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $valor);
        if (!$fecha || $fecha->format('Y-m-d\TH:i') !== $valor) {
            throw new ErrorHttp('Revisa la fecha y la hora.');
        }
        return $fecha;
    }
}
