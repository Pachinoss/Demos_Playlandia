<?php
declare(strict_types=1);
namespace Playlandia\Core;

final class Renderizador
{
    public function contenido(string $vista, array $datos = []): string
    {
        $archivo = RAIZ_APLICACION . '/views/' . $vista . '.php';
        if (!is_file($archivo)) {
            throw new \RuntimeException('No existe la vista solicitada.');
        }
        extract($datos, EXTR_SKIP);
        ob_start();
        try {
            require $archivo;
            return ob_get_clean();
        } catch (\Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    }

    public function mostrar(string $vista, array $datos = [], ?string $diseno = 'personal'): void
    {
        $contenido = $this->contenido($vista, $datos);
        echo $diseno
            ? $this->contenido(
                'layouts/' . $diseno,
                array_replace($datos, ['contenido' => $contenido]),
            )
            : $contenido;
    }
}
