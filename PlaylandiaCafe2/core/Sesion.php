<?php
declare(strict_types=1);
namespace Playlandia\Core;

final class Sesion
{
    public static function iniciar(string $carpeta): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0700, true);
        }
        session_save_path($carpeta);
        session_name('PLAYLANDIA_CAFE2');
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'path' => (defined('RUTA_BASE') ? RUTA_BASE : '') . '/',
        ]);
        session_start();
    }

    public static function token(): string
    {
        $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
        return $_SESSION['csrf'];
    }

    public static function comprobarToken(array $datos): void
    {
        $token = $datos['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!is_string($token) || !hash_equals(self::token(), $token)) {
            throw new ErrorHttp(
                'Tu sesión de seguridad ha caducado. Recarga la página y vuelve a intentarlo.',
                403,
            );
        }
    }

    public static function aviso(string $mensaje, bool $correcto = true): void
    {
        $_SESSION['aviso'] = ['mensaje' => $mensaje, 'correcto' => $correcto];
    }

    public static function consumirAviso(): ?array
    {
        $aviso = $_SESSION['aviso'] ?? null;
        unset($_SESSION['aviso']);
        return $aviso;
    }
}
