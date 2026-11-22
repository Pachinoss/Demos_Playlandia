<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\{Estado, Registros};
use Playlandia\Core\{ErrorHttp, Validacion};

final class ServicioCuentas
{
    public function cobrar(array &$estado, array $datos, array $usuario): string
    {
        $familia = (string) ($datos['familia_id'] ?? '');
        Registros::buscar($estado['familias'], $familia);
        if (Estado::sesionesActivas($estado, $familia)) {
            throw new ErrorHttp('Registra primero la salida de los niños de esta familia.');
        }
        if (Estado::pedidosPendientes($estado, $familia)) {
            throw new ErrorHttp('Sirve todos los pedidos antes de cobrar.');
        }
        $saldo = Estado::saldo($estado, $familia);
        $modalidad = $datos['modalidad'] ?? 'total';
        $importe = match ($modalidad) {
            'total' => $saldo,
            'partes' => (int) ceil(
                $saldo / Validacion::entero($datos, 'partes', 1, 20, 'las partes pendientes'),
            ),
            'importe' => Validacion::centimos($datos['importe'] ?? ''),
            default => throw new ErrorHttp('Selecciona cómo quieres cobrar.'),
        };
        if ($saldo <= 0 || $importe <= 0 || $importe > $saldo) {
            throw new ErrorHttp(
                'El importe debe ser mayor que cero y no superar el saldo pendiente.',
            );
        }
        $metodo = $datos['metodo'] ?? '';
        if (!in_array($metodo, ['efectivo', 'tarjeta'], true)) {
            throw new ErrorHttp('Selecciona efectivo o tarjeta.');
        }
        $estado['cobros'][] = [
            'id' => Registros::identificador(),
            'familia_id' => $familia,
            'importe' => $importe,
            'metodo' => $metodo,
            'creado_en' => Registros::ahora(),
            'empleado_nombre' => $usuario['nombre'],
        ];
        if (Estado::saldo($estado, $familia) === 0) {
            foreach ($estado['mesas'] as &$mesa) {
                if ($mesa['familia_id'] === $familia) {
                    $mesa['familia_id'] = null;
                    $mesa['turno'] = ($mesa['turno'] ?? 0) + 1;
                }
            }
            unset($mesa);
        }
        return 'Cobro registrado · ' . euros($importe);
    }
}
