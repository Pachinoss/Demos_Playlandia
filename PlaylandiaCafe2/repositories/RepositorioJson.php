<?php
declare(strict_types=1);
namespace Playlandia\Repositories;

final class RepositorioJson implements RepositorioEstado
{
    public function __construct(private string $carpeta, private DatosEjemplo $ejemplos) {}

    public function consultar(string $plan): array
    {
        return $this->transaccion($plan, fn(array &$estado): array => $estado);
    }

    public function transaccion(string $plan, callable $operacion): mixed
    {
        if (!is_dir($this->carpeta)) {
            mkdir($this->carpeta, 0700, true);
        }
        $archivo = fopen($this->carpeta . '/' . $plan . '.json', 'c+');
        if (!$archivo || !flock($archivo, LOCK_EX)) {
            throw new \RuntimeException('No se pudo abrir el almacenamiento local.');
        }
        try {
            $contenido = stream_get_contents($archivo);
            $estado =
                $contenido !== ''
                    ? json_decode($contenido, true, 512, JSON_THROW_ON_ERROR)
                    : $this->ejemplos->crear($plan);
            $resultado = $operacion($estado);
            $json = json_encode($estado, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            rewind($archivo);
            ftruncate($archivo, 0);
            if (fwrite($archivo, $json) !== strlen($json)) {
                throw new \RuntimeException('No se pudieron guardar los cambios.');
            }
            fflush($archivo);
            return $resultado;
        } finally {
            flock($archivo, LOCK_UN);
            fclose($archivo);
        }
    }
}
