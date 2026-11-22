<?php
declare(strict_types=1);
namespace Playlandia\Models;

final class ConsultasPanel
{
    public function familias(array $estado, string $busqueda): array
    {
        return array_values(
            array_filter($estado['familias'], function (array $familia) use ($busqueda): bool {
                $texto = implode(' ', [
                    $familia['nombre'],
                    $familia['responsable'],
                    $familia['telefono'],
                    $familia['correo'] ?? '',
                    implode(' ', array_column($familia['ninos'], 'nombre')),
                ]);
                return $this->coincide($texto, $busqueda);
            }),
        );
    }

    public function sesiones(array $estado, string $busqueda = '', bool $soloAvisos = false): array
    {
        $resultado = [];
        foreach (Estado::sesionesActivas($estado) as $sesion) {
            $familia = Estado::familia($estado, $sesion['familia_id']);
            $restante = strtotime(Estado::salidaPrevista($sesion)) - time();
            if (
                !$this->coincide($sesion['nino_nombre'] . ' ' . $familia, $busqueda) ||
                ($soloAvisos && $restante > 300)
            ) {
                continue;
            }
            $sesion['familia_nombre'] = $familia;
            $sesion['restante'] = $restante;
            $sesion['prevista'] = Estado::salidaPrevista($sesion);
            $sesion['tono'] = $restante <= 0 ? 'red' : ($restante <= 300 ? 'orange' : 'green');
            $sesion['etiqueta'] =
                $restante <= 0
                    ? 'Tiempo excedido'
                    : ($restante <= 300
                        ? 'Últimos minutos'
                        : 'Jugando');
            $resultado[] = $sesion;
        }
        return $resultado;
    }

    public function historial(array $estado, string $busqueda, string $dia): array
    {
        $visitas = [];
        foreach ($estado['sesiones'] as $sesion) {
            if (!$sesion['salida']) {
                continue;
            }
            $familia = Estado::familia($estado, $sesion['familia_id']);
            $fecha = (new \DateTimeImmutable($sesion['entrada']))
                ->setTimezone(new \DateTimeZone(date_default_timezone_get()))
                ->format('Y-m-d');
            if (
                !$this->coincide($sesion['nino_nombre'] . ' ' . $familia, $busqueda) ||
                ($dia !== '' && $fecha !== $dia)
            ) {
                continue;
            }
            $sesion['familia_nombre'] = $familia;
            $sesion['duracion'] = (int) ceil(
                (strtotime($sesion['salida']) - strtotime($sesion['entrada'])) / 60,
            );
            $visitas[] = $sesion;
        }
        usort($visitas, fn(array $a, array $b): int => strcmp($b['entrada'], $a['entrada']));
        return $visitas;
    }

    public function resumen(array $estado): array
    {
        $activas = Estado::sesionesActivas($estado);
        return [
            'jugando' => count($activas),
            'libres' => 25 - count($activas),
            'familias' => count(array_unique(array_column($activas, 'familia_id'))),
            'avisos' => count($this->sesiones($estado, '', true)),
            'ocupadas' => count(
                array_filter(
                    $estado['mesas'] ?? [],
                    fn(array $mesa): bool => (bool) $mesa['familia_id'],
                ),
            ),
        ];
    }

    public function estadisticas(array $estado, int $periodo): array
    {
        $desde = new \DateTimeImmutable('today -' . ($periodo - 1) . ' days');
        $dias = [];
        for ($indice = 0; $indice < $periodo; $indice++) {
            $dia = $desde->modify('+' . $indice . ' days');
            $dias[$dia->format('Y-m-d')] = [
                'fecha' => $dia->format('Y-m-d'),
                'visitas' => 0,
                'importe' => 0,
            ];
        }
        $cobros = 0;
        foreach ($estado['cobros'] as $cobro) {
            $dia = $this->diaLocal($cobro['creado_en']);
            if (isset($dias[$dia])) {
                $dias[$dia]['importe'] += $cobro['importe'];
                $cobros++;
            }
        }
        foreach ($estado['sesiones'] as $sesion) {
            $dia = $this->diaLocal($sesion['entrada']);
            if (isset($dias[$dia])) {
                $dias[$dia]['visitas']++;
            }
        }
        $productos = [];
        foreach ($estado['pedidos'] as $pedido) {
            if (
                $pedido['estado'] !== 'servido' ||
                !isset($dias[$this->diaLocal($pedido['creado_en'])])
            ) {
                continue;
            }
            foreach ($pedido['lineas'] as $linea) {
                $nombre = $linea['nombre'];
                $productos[$nombre] ??= ['nombre' => $nombre, 'cantidad' => 0, 'importe' => 0];
                $productos[$nombre]['cantidad'] += $linea['cantidad'];
                $productos[$nombre]['importe'] += $linea['cantidad'] * $linea['precio'];
            }
        }
        usort($productos, fn(array $a, array $b): int => $b['cantidad'] <=> $a['cantidad']);
        $total = array_sum(array_column($dias, 'importe'));
        return [
            'dias' => array_values($dias),
            'productos' => $productos,
            'ingresos' => $total,
            'visitas' => array_sum(array_column($dias, 'visitas')),
            'cobros' => $cobros,
            'media' => $cobros ? (int) round($total / $cobros) : 0,
            'maximo' => max(100, ...array_column($dias, 'importe')),
        ];
    }

    public function coincide(string $texto, string $busqueda): bool
    {
        return str_contains(mb_strtolower($texto), mb_strtolower(trim($busqueda)));
    }

    private function diaLocal(string $valor): string
    {
        return (new \DateTimeImmutable($valor))
            ->setTimezone(new \DateTimeZone(date_default_timezone_get()))
            ->format('Y-m-d');
    }
}
