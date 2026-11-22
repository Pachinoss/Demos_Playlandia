<?php
declare(strict_types=1);
namespace Playlandia\Controllers;
use Playlandia\Core\Respuesta;

final class ControladorNotificaciones extends ControladorPersonalBase
{
    public function mostrar(string $plan): void
    {
        $datos = $this->datos($plan, '', 'Notificaciones');
        $e = $datos['estado'];
        $avisos = [];
        foreach ($e['solicitudes'] ?? [] as $s) {
            if ($s['estado'] === 'pendiente') {
                $avisos[] = [
                    'id' => 'tiempo-' . $s['id'],
                    'texto' => $s['nino_nombre'] . ' solicita 15 minutos más',
                    'url' => url($plan . '/sesiones?estado=avisos'),
                ];
            }
        }
        foreach ($e['pedidos'] ?? [] as $p) {
            if ($p['estado'] === 'pendiente') {
                $avisos[] = [
                    'id' => 'pedido-' . $p['id'],
                    'texto' => 'Nuevo pedido de cafetería',
                    'url' => url($plan . '/pedidos'),
                ];
            }
        }
        foreach ($e['reservas'] ?? [] as $r) {
            if ($r['estado'] === 'pendiente') {
                $avisos[] = [
                    'id' => 'reserva-' . $r['id'],
                    'texto' => 'Nueva reserva del local',
                    'url' => url($plan . '/reservas'),
                ];
            }
        }
        Respuesta::json([
            'avisos' => $avisos,
            'sonido' => $e['sonido_notificacion'] ?? 'confirmation_001.ogg',
        ]);
    }
}
