<?php
declare(strict_types=1);
namespace Playlandia\Repositories;

final class DatosEjemplo
{
    public function crear(string $plan): array
    {
        $datos = json_decode(
            file_get_contents(RAIZ_APLICACION . '/data/' . $plan . '.json'),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );
        $diferencia = time() - strtotime($datos['referencia']);
        $estado = (new AdaptadorEstado())->aEspanol($datos['estado']);
        return $this->actualizarFechas($estado, $diferencia);
    }

    private function actualizarFechas(array $datos, int $diferencia): array
    {
        foreach ($datos as $campo => $valor) {
            if (is_array($valor)) {
                $datos[$campo] = $this->actualizarFechas($valor, $diferencia);
            } elseif (is_string($valor) && preg_match('/^\d{4}-\d{2}-\d{2}T.*Z$/', $valor)) {
                $datos[$campo] = gmdate('Y-m-d\TH:i:s\Z', strtotime($valor) + $diferencia);
            }
        }
        return $datos;
    }
}
