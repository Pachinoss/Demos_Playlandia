<?php
declare(strict_types=1);
namespace Playlandia\Models;

use Playlandia\Core\ErrorHttp;

final class Registros
{
    public static function indice(array $registros, string $id): int
    {
        foreach ($registros as $indice => $registro) {
            if ($registro['id'] === $id) {
                return $indice;
            }
        }
        throw new ErrorHttp('No se ha encontrado el registro.');
    }

    public static function buscar(array $registros, string $id): array
    {
        return $registros[self::indice($registros, $id)];
    }

    public static function ahora(): string
    {
        return gmdate('Y-m-d\TH:i:s\Z');
    }

    public static function identificador(): string
    {
        return bin2hex(random_bytes(8));
    }

    public static function actividad(array &$estado, string $mensaje): void
    {
        array_unshift($estado['actividad'], [
            'id' => self::identificador(),
            'texto' => $mensaje,
            'momento' => self::ahora(),
        ]);
        $estado['actividad'] = array_slice($estado['actividad'], 0, 80);
    }
}
