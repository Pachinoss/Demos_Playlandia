<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\{Estado, Registros};
use Playlandia\Core\ErrorHttp;

final class ServicioMesas
{
    public function asignar(array &$estado, array $datos): string
    {
        $indice = Registros::indice($estado['mesas'], (string) ($datos['id'] ?? ''));
        if (!empty($estado['mesas'][$indice]['retirada'])) {
            throw new ErrorHttp('Esta mesa está retirada.');
        }
        if ($estado['mesas'][$indice]['familia_id']) {
            throw new ErrorHttp('Esta mesa ya está ocupada.');
        }
        $familia = Registros::buscar($estado['familias'], (string) ($datos['familia_id'] ?? ''));
        foreach ($estado['mesas'] as $mesa) {
            if ($mesa['familia_id'] === $familia['id']) {
                throw new ErrorHttp('La familia ya tiene otra mesa.');
            }
        }
        $estado['mesas'][$indice]['familia_id'] = $familia['id'];
        $estado['mesas'][$indice]['turno'] = ($estado['mesas'][$indice]['turno'] ?? 0) + 1;
        return 'Mesa ' . $estado['mesas'][$indice]['numero'] . ' asignada';
    }

    public function liberar(array &$estado, array $datos): string
    {
        $indice = Registros::indice($estado['mesas'], (string) ($datos['id'] ?? ''));
        $familia = $estado['mesas'][$indice]['familia_id'];
        if (!$familia) {
            throw new ErrorHttp('La mesa ya está libre.');
        }
        if (
            Estado::saldo($estado, $familia) > 0 ||
            Estado::pedidosPendientes($estado, $familia) ||
            Estado::sesionesActivas($estado, $familia)
        ) {
            throw new ErrorHttp(
                'Finaliza las sesiones, sirve los pedidos y liquida la cuenta antes de liberar la mesa.',
            );
        }
        $estado['mesas'][$indice]['familia_id'] = null;
        $estado['mesas'][$indice]['turno'] = ($estado['mesas'][$indice]['turno'] ?? 0) + 1;
        return 'Mesa liberada';
    }

    public function prepararQr(array &$estado): void
    {
        foreach ($estado['mesas'] as &$mesa) {
            if (!empty($mesa['retirada'])) {
                continue;
            }
            $mesa['qr'] ??= bin2hex(random_bytes(24));
        }
    }

    public function crear(array &$estado, array $datos): string
    {
        $numero = \Playlandia\Core\Validacion::entero(
            $datos,
            'numero',
            1,
            999,
            'el número de mesa',
        );
        $plazas = \Playlandia\Core\Validacion::entero($datos, 'plazas', 1, 30, 'las plazas');
        foreach ($estado['mesas'] as $mesa) {
            if (empty($mesa['retirada']) && (int) $mesa['numero'] === $numero) {
                throw new ErrorHttp('Ya existe una mesa con ese número.');
            }
        }
        $estado['mesas'][] = [
            'id' => Registros::identificador(),
            'numero' => $numero,
            'plazas' => $plazas,
            'familia_id' => null,
            'qr' => bin2hex(random_bytes(24)),
            'turno' => 0,
        ];
        return 'Mesa añadida con su QR';
    }

    public function eliminar(array &$estado, array $datos): string
    {
        $i = Registros::indice($estado['mesas'], (string) ($datos['id'] ?? ''));
        if ($estado['mesas'][$i]['familia_id']) {
            throw new ErrorHttp('Libera la mesa antes de quitarla.');
        }
        // Conservamos el registro para los pedidos históricos; el QR deja de ser válido.
        $estado['mesas'][$i]['retirada'] = true;
        $estado['mesas'][$i]['qr'] = null;
        return 'Mesa retirada y QR desactivado';
    }
}
