<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\Registros;
use Playlandia\Core\Validacion;

final class ServicioProductos
{
    public function guardar(array &$estado, array $datos): string
    {
        $id = (string) ($datos['id'] ?? '');
        $precio = Validacion::centimos($datos['precio'] ?? '');
        Validacion::entero(['precio' => $precio], 'precio', 1, 50000, 'el precio');
        $producto = [
            'id' => $id ?: Registros::identificador(),
            'nombre' => Validacion::texto($datos, 'nombre', 'nombre del producto', 100),
            'categoria' => Validacion::texto($datos, 'categoria', 'categoría', 40),
            'precio' => $precio,
            'icono' => (string) ($datos['icono'] ?? 'coffee'),
            'activo' => isset($datos['activo']) && $datos['activo'] !== '0',
        ];
        if ($id !== '') {
            $estado['productos'][Registros::indice($estado['productos'], $id)] = $producto;
        } else {
            $estado['productos'][] = $producto;
        }
        return 'Catálogo actualizado';
    }
}
