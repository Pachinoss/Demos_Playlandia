<?php
declare(strict_types=1);
namespace Playlandia\Models;

final class ConsultaFamilia
{
    public function preparar(array $datos): array
    {
        $ninos = [];
        $activas = 0;
        foreach ($datos['familia']['ninos'] as $nino) {
            $nino['sesion'] = null;
            $nino['solicitud'] = null;
            foreach ($datos['sesiones'] as $sesion) {
                if ($sesion['nino_id'] === $nino['id'] && !$sesion['salida']) {
                    $sesion['prevista'] = Estado::salidaPrevista($sesion);
                    $sesion['restante'] = strtotime($sesion['prevista']) - time();
                    $nino['sesion'] = $sesion;
                    $activas++;
                    foreach ($datos['solicitudes'] as $solicitud) {
                        if ($solicitud['sesion_id'] === $sesion['id']) {
                            $nino['solicitud'] = $solicitud;
                        }
                    }
                }
            }
            $ninos[] = $nino;
        }
        $visitas = array_values(
            array_filter($datos['sesiones'], fn(array $sesion): bool => (bool) $sesion['salida']),
        );
        usort($visitas, fn(array $a, array $b): int => strcmp($b['entrada'], $a['entrada']));
        return ['ninos' => $ninos, 'activas' => $activas, 'visitas' => $visitas];
    }
}
