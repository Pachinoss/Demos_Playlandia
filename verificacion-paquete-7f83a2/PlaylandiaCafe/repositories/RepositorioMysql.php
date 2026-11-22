<?php
declare(strict_types=1);
namespace Playlandia\Repositories;

use PDO;

final class RepositorioMysql implements RepositorioEstado
{
    public function __construct(private PDO $conexion, private AdaptadorEstado $adaptador)
    {
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->conexion->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    }

    public function consultar(string $plan): array
    {
        $consulta = $this->conexion->prepare('SELECT state FROM demo_environments WHERE plan = ?');
        $consulta->execute([$plan]);
        $contenido = $consulta->fetchColumn();
        if ($contenido === false) {
            throw new \RuntimeException(
                'No existe el entorno solicitado en la base de datos actual.',
            );
        }
        return $this->adaptador->aEspanol(json_decode($contenido, true, 512, JSON_THROW_ON_ERROR));
    }

    public function transaccion(string $plan, callable $operacion): mixed
    {
        $this->conexion->beginTransaction();
        try {
            $consulta = $this->conexion->prepare(
                'SELECT state FROM demo_environments WHERE plan = ? FOR UPDATE',
            );
            $consulta->execute([$plan]);
            $contenido = $consulta->fetchColumn();
            if ($contenido === false) {
                throw new \RuntimeException(
                    'No existe el entorno solicitado en la base de datos actual.',
                );
            }
            $estado = $this->adaptador->aEspanol(
                json_decode($contenido, true, 512, JSON_THROW_ON_ERROR),
            );
            $resultado = $operacion($estado);
            $guardar = $this->conexion->prepare(
                'UPDATE demo_environments SET state = ? WHERE plan = ?',
            );
            $guardar->execute([
                json_encode(
                    $this->adaptador->aFormatoActual($estado),
                    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
                ),
                $plan,
            ]);
            $this->conexion->commit();
            return $resultado;
        } catch (\Throwable $error) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }
            throw $error;
        }
    }
}
