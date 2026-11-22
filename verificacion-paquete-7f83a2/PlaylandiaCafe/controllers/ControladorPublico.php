<?php
declare(strict_types=1);
namespace Playlandia\Controllers;

use Playlandia\Core\{ErrorHttp, Renderizador, Respuesta};
use Playlandia\Models\{Estado, Registros};
use Playlandia\Repositories\RepositorioEstado;
use Playlandia\Services\{ServicioPedidos, ServicioReservas};

final class ControladorPublico
{
    public function __construct(
        private RepositorioEstado $repositorio,
        private Renderizador $vistas,
    ) {}

    public function reserva(string $plan): void
    {
        $this->vistas->mostrar('family/reserva', compact('plan'), 'familia');
    }
    public function reservar(string $plan): void
    {
        Respuesta::operacion(
            fn() => $this->repositorio->transaccion(
                $plan,
                fn(array &$e) => (new ServicioReservas())->crear($e, $_POST),
            ),
            url($plan . '/reserva'),
            'Reserva enviada',
        );
    }
    private function mesa(array $estado, string $token): array
    {
        foreach ($estado['mesas'] as $mesa) {
            if (
                empty($mesa['retirada']) &&
                !empty($mesa['qr']) &&
                hash_equals($mesa['qr'], $token)
            ) {
                return $mesa;
            }
        }
        throw new ErrorHttp('El QR de esta mesa ya no está disponible.', 404);
    }
    private function comprobarPlan(string $plan): void
    {
        if ($plan !== 'profesional') {
            throw new ErrorHttp('Los pedidos por QR pertenecen al Plan Profesional.', 404);
        }
    }
    public function carta(string $plan): void
    {
        $this->comprobarPlan($plan);
        $estado = $this->repositorio->consultar($plan);
        $mesa = $this->mesa($estado, (string) ($_GET['qr'] ?? ($_SESSION['mesa_qr'][$plan] ?? '')));
        $_SESSION['mesa_qr'][$plan] = $mesa['qr'];
        $productos = array_filter($estado['productos'], fn($p) => $p['activo']);
        $registrado = isset($_SESSION['familia'][$plan]);
        $this->vistas->mostrar(
            'family/carta',
            compact('plan', 'mesa', 'productos', 'registrado'),
            'familia',
        );
    }
    public function pedir(string $plan): void
    {
        $this->comprobarPlan($plan);
        $token = (string) ($_POST['qr'] ?? '');
        Respuesta::operacion(
            function () use ($plan, $token): string {
                return $this->repositorio->transaccion($plan, function (array &$e) use (
                    $plan,
                    $token,
                ): string {
                    $mesa = $this->mesa($e, $token);
                    if ((string) ($mesa['turno'] ?? 0) !== (string) ($_POST['turno'] ?? '')) {
                        throw new ErrorHttp(
                            'La mesa ha cambiado. Recarga la carta antes de pedir.',
                        );
                    }
                    $familia = $_SESSION['familia'][$plan] ?? null;
                    if ($familia) {
                        Registros::buscar($e['familias'], $familia);
                        if ($mesa['familia_id'] && $mesa['familia_id'] !== $familia) {
                            throw new ErrorHttp(
                                'La mesa está asignada a otra cuenta. Consulta al personal.',
                            );
                        }
                        foreach ($e['mesas'] as $otra) {
                            if ($otra['id'] !== $mesa['id'] && $otra['familia_id'] === $familia) {
                                throw new ErrorHttp(
                                    'Tu familia ya tiene otra mesa asignada. Consulta al personal.',
                                );
                            }
                        }
                    }
                    if (!$mesa['familia_id']) {
                        if (!$familia) {
                            $familia = Registros::identificador();
                            $e['familias'][] = [
                                'id' => $familia,
                                'nombre' => 'Invitados · mesa ' . $mesa['numero'],
                                'responsable' => 'Invitado',
                                'telefono' => '',
                                'ninos' => [],
                                'origen' => 'invitado',
                                'creado_en' => Registros::ahora(),
                            ];
                        }
                        $i = Registros::indice($e['mesas'], $mesa['id']);
                        $e['mesas'][$i]['familia_id'] = $familia;
                        $e['mesas'][$i]['turno'] = ($mesa['turno'] ?? 0) + 1;
                    }
                    // El QR identifica la mesa; el servidor fija la cuenta, los precios y los productos.
                    $mensaje = (new ServicioPedidos())->crear($e, [
                        'mesa_id' => $mesa['id'],
                        'cantidades' => $_POST['cantidades'] ?? [],
                        'nota' => $_POST['nota'] ?? '',
                    ]);
                    Registros::actividad($e, $mensaje . ' · desde QR');
                    return 'Pedido enviado a la mesa ' .
                        $mesa['numero'] .
                        '. El personal lo preparará enseguida.';
                });
            },
            url($plan . '/carta?qr=' . rawurlencode($token)),
            'Pedido enviado',
        );
    }
}
