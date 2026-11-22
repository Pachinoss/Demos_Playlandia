<?php
declare(strict_types=1);
namespace Playlandia\Core;

final class Validacion
{
    public static function texto(
        array $datos,
        string $campo,
        string $etiqueta,
        int $maximo = 150,
    ): string {
        $valor = $datos[$campo] ?? null;
        if (!is_string($valor) || trim($valor) === '' || mb_strlen(trim($valor)) > $maximo) {
            throw new ErrorHttp('Revisa el campo ' . $etiqueta . '.');
        }
        return trim($valor);
    }

    public static function entero(
        array $datos,
        string $campo,
        int $minimo,
        int $maximo,
        string $etiqueta,
    ): int {
        $valor = filter_var($datos[$campo] ?? null, FILTER_VALIDATE_INT);
        if ($valor === false || $valor < $minimo || $valor > $maximo) {
            throw new ErrorHttp('Revisa ' . $etiqueta . '.');
        }
        return $valor;
    }

    public static function correo(array $datos): string
    {
        $correo = strtolower(self::texto($datos, 'correo', 'correo electrónico', 120));
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new ErrorHttp('Introduce un correo electrónico válido.');
        }
        return $correo;
    }

    public static function centimos(mixed $valor): int
    {
        if (!is_string($valor) || !preg_match('/^\d+(?:[.,]\d{1,2})?$/', $valor)) {
            throw new ErrorHttp('Introduce un importe válido con un máximo de dos decimales.');
        }
        $partes = preg_split('/[.,]/', $valor);
        return (int) $partes[0] * 100 + (int) str_pad($partes[1] ?? '', 2, '0');
    }
}
