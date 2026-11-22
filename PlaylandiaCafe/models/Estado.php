<?php
declare(strict_types=1);
namespace Playlandia\Models;

final class Estado
{
    public static function sesionesActivas(array $estado, ?string $familia = null): array
    {
        return array_values(
            array_filter(
                $estado['sesiones'],
                fn(array $sesion): bool => !$sesion['salida'] &&
                    ($familia === null || $sesion['familia_id'] === $familia),
            ),
        );
    }

    public static function saldo(array $estado, string $familia): int
    {
        $total = 0;
        foreach ($estado['conceptos'] as $concepto) {
            if ($concepto['familia_id'] === $familia) {
                $total += $concepto['importe'];
            }
        }
        foreach ($estado['cobros'] as $cobro) {
            if ($cobro['familia_id'] === $familia) {
                $total -= $cobro['importe'];
            }
        }
        return $total;
    }

    public static function pedidosPendientes(array $estado, string $familia): array
    {
        return array_values(
            array_filter(
                $estado['pedidos'],
                fn(array $pedido): bool => $pedido['familia_id'] === $familia &&
                    $pedido['estado'] !== 'servido',
            ),
        );
    }

    public static function familia(array $estado, string $id): string
    {
        return Registros::buscar($estado['familias'], $id)['nombre'];
    }

    public static function salidaPrevista(array $sesion): string
    {
        return gmdate('Y-m-d\TH:i:s\Z', strtotime($sesion['entrada']) + $sesion['minutos'] * 60);
    }

    public static function usuario(array $estado, string $id): array
    {
        $usuario = Registros::buscar($estado['personal'], $id);
        if (!$usuario['activo']) {
            throw new \Playlandia\Core\ErrorHttp('Este usuario está desactivado.', 403);
        }
        return $usuario;
    }

    public static function sinCredenciales(array $estado): array
    {
        unset($estado['cuentas_familia'], $estado['intentos_acceso']);
        return $estado;
    }
}
