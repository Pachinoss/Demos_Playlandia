<?php
declare(strict_types=1);
namespace Playlandia\Core;

final class Respuesta
{
    public static function quiereJson(): bool
    {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }

    public static function json(array $datos, int $codigo = 200): void
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    public static function redirigir(string $destino): void
    {
        header('Location: ' . $destino, true, 303);
    }

    public static function operacion(callable $accion, string $destino, string $mensaje): void
    {
        Sesion::comprobarToken($_POST);
        try {
            $resultado = $accion();
            $texto = is_string($resultado) ? $resultado : $mensaje;
            Sesion::aviso($texto);
            if (self::quiereJson()) {
                self::json(['correcto' => true, 'mensaje' => $texto, 'destino' => $destino]);
            } else {
                self::redirigir($destino);
            }
        } catch (ErrorHttp $error) {
            if (self::quiereJson()) {
                self::json(
                    ['correcto' => false, 'mensaje' => $error->getMessage()],
                    $error->estado,
                );
            } else {
                Sesion::aviso($error->getMessage(), false);
                self::redirigir($destino);
            }
        }
    }
}
