<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\Registros;
use Playlandia\Core\{ErrorHttp, Validacion};

final class ServicioPedidos
{
    public function crear(array &$estado, array $datos): string
    {
        $mesa = Registros::buscar($estado['mesas'], (string) ($datos['mesa_id'] ?? ''));
        if (!empty($mesa['retirada'])) throw new ErrorHttp('Esta mesa ya no está disponible.');
        if (!$mesa['familia_id']) {
            throw new ErrorHttp('Asigna una familia a esta mesa.');
        }
        $cantidades = $datos['cantidades'] ?? [];
        if (!is_array($cantidades) || count($cantidades) > 50) {
            throw new ErrorHttp('Revisa los productos del pedido.');
        }
        $pedido = [
            'id' => Registros::identificador(),
            'mesa_id' => $mesa['id'],
            'familia_id' => $mesa['familia_id'],
            'lineas' => [],
            'nota' => mb_substr((string) ($datos['nota'] ?? ''), 0, 300),
            'estado' => 'pendiente',
            'creado_en' => Registros::ahora(),
        ];
        foreach ($cantidades as $productoId => $cantidad) {
            $unidades = Validacion::entero(
                ['cantidad' => $cantidad],
                'cantidad',
                0,
                30,
                'la cantidad',
            );
            if ($unidades === 0) {
                continue;
            }
            $producto = Registros::buscar($estado['productos'], (string) $productoId);
            if (!$producto['activo']) {
                throw new ErrorHttp('El producto ' . $producto['nombre'] . ' no está disponible.');
            }
            $pedido['lineas'][] = [
                'producto_id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'cantidad' => $unidades,
            ];
        }
        if (!$pedido['lineas']) {
            throw new ErrorHttp('Añade productos al pedido.');
        }
        foreach ($pedido['lineas'] as $linea) {
            $estado['conceptos'][] = [
                'id' => Registros::identificador(),
                'familia_id' => $mesa['familia_id'],
                'descripcion' => $linea['nombre'],
                'importe' => $linea['precio'] * $linea['cantidad'],
                'cantidad' => $linea['cantidad'],
                'pedido_id' => $pedido['id'],
                'creado_en' => Registros::ahora(),
            ];
        }
        $estado['pedidos'][] = $pedido;
        return 'Nuevo pedido · mesa ' . $mesa['numero'];
    }

    public function avanzar(array &$estado, array $datos): string
    {
        $indice = Registros::indice($estado['pedidos'], (string) ($datos['id'] ?? ''));
        $pasos = ['pendiente', 'preparando', 'listo', 'servido'];
        $posicion = array_search($estado['pedidos'][$indice]['estado'], $pasos, true);
        if ($posicion === false || $posicion === 3) {
            throw new ErrorHttp('El pedido ya está servido.');
        }
        $estado['pedidos'][$indice]['estado'] = $pasos[$posicion + 1];
        return 'Estado del pedido actualizado';
    }
}
