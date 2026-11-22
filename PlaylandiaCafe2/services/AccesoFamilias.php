<?php
declare(strict_types=1);
namespace Playlandia\Services;

use Playlandia\Models\Registros;
use Playlandia\Core\{ErrorHttp, Validacion};
use Playlandia\Repositories\RepositorioEstado;

final class AccesoFamilias
{
    public function __construct(
        private RepositorioEstado $repositorio,
        private ServicioFamilias $familias,
    ) {}

    public function tieneSesion(string $plan): bool
    {
        return isset($_SESSION['familia'][$plan]);
    }

    public function registrar(string $plan, array $datos): void
    {
        $correo = Validacion::correo($datos);
        $contrasena = $datos['contrasena'] ?? '';
        if (!is_string($contrasena) || mb_strlen($contrasena) < 8 || strlen($contrasena) > 72) {
            throw new ErrorHttp('La contraseña debe tener al menos 8 caracteres y un máximo de 72 bytes.');
        }
        $id = $this->repositorio->transaccion($plan, function (array &$estado) use (
            $datos,
            $correo,
            $contrasena,
        ): string {
            foreach ($estado['cuentas_familia'] ?? [] as $cuenta) {
                if ($cuenta['correo'] === $correo) {
                    throw new ErrorHttp(
                        'Este correo ya tiene una cuenta en este plan. Inicia sesión.',
                    );
                }
            }
            $ficha = array_intersect_key(
                $datos,
                array_flip(['nombre', 'responsable', 'telefono', 'ninos']),
            );
            $mensaje = $this->familias->guardar($estado, $ficha);
            $indice = count($estado['familias']) - 1;
            $id = $estado['familias'][$indice]['id'];
            $estado['familias'][$indice]['correo'] = $correo;
            $estado['familias'][$indice]['origen'] = 'familia';
            $estado['cuentas_familia'][] = [
                'familia_id' => $id,
                'correo' => $correo,
                'contrasena_hash' => password_hash($contrasena, PASSWORD_DEFAULT),
            ];
            Registros::actividad($estado, $mensaje);
            return $id;
        });
        $this->autenticar($plan, $id);
    }

    public function entrar(string $plan, array $datos): void
    {
        $correo = Validacion::correo($datos);
        $contrasena = $datos['contrasena'] ?? '';
        if (!is_string($contrasena) || strlen($contrasena) > 72) {
            throw new ErrorHttp('Correo o contraseña incorrectos.');
        }
        $resultado = $this->repositorio->transaccion($plan, function (array &$estado) use (
            $correo,
            $contrasena,
        ): array {
            $clave = hash('sha256', $correo);
            $intentos = array_filter(
                $estado['intentos_acceso'] ?? [],
                fn(array $intento): bool => $intento['hasta'] > time(),
            );
            if (($intentos[$clave]['intentos'] ?? 0) >= 5) {
                return ['error' => 'Demasiados intentos. Espera cinco minutos.', 'codigo' => 429];
            }
            foreach ($estado['cuentas_familia'] ?? [] as $cuenta) {
                if (
                    $cuenta['correo'] === $correo &&
                    password_verify($contrasena, $cuenta['contrasena_hash'])
                ) {
                    unset($intentos[$clave]);
                    $estado['intentos_acceso'] = $intentos;
                    return ['familia_id' => $cuenta['familia_id']];
                }
            }
            $intentos[$clave] = [
                'intentos' => ($intentos[$clave]['intentos'] ?? 0) + 1,
                'hasta' => time() + 300,
            ];
            $estado['intentos_acceso'] = array_slice($intentos, -500, null, true);
            return ['error' => 'Correo o contraseña incorrectos.', 'codigo' => 422];
        });
        if (isset($resultado['error'])) {
            throw new ErrorHttp($resultado['error'], $resultado['codigo']);
        }
        $this->autenticar($plan, $resultado['familia_id']);
    }

    public function consultar(string $plan): array
    {
        $id = $this->identificador($plan);
        $estado = $this->repositorio->consultar($plan);
        $familia = Registros::buscar($estado['familias'], $id);
        $sesiones = array_values(
            array_filter(
                $estado['sesiones'],
                fn(array $sesion): bool => $sesion['familia_id'] === $id,
            ),
        );
        foreach ($sesiones as &$sesion) {
            unset($sesion['importe']);
        }
        unset($sesion);
        $solicitudes = array_values(
            array_filter(
                $estado['solicitudes'] ?? [],
                fn(array $solicitud): bool => $solicitud['familia_id'] === $id,
            ),
        );
        return ['familia' => $familia, 'sesiones' => $sesiones, 'solicitudes' => $solicitudes];
    }

    public function solicitarTiempo(string $plan, array $datos): void
    {
        $familia = $this->identificador($plan);
        $this->repositorio->transaccion($plan, function (array &$estado) use (
            $familia,
            $datos,
        ): void {
            $sesion = Registros::buscar($estado['sesiones'], (string) ($datos['sesion_id'] ?? ''));
            if ($sesion['familia_id'] !== $familia || $sesion['salida']) {
                throw new ErrorHttp(
                    'Solo puedes pedir más tiempo para una sesión activa de tu familia.',
                );
            }
            if ($sesion['minutos'] + 15 > 480) {
                throw new ErrorHttp('La sesión ha alcanzado su duración máxima.');
            }
            foreach ($estado['solicitudes'] ?? [] as $solicitud) {
                if (
                    $solicitud['sesion_id'] === $sesion['id'] &&
                    $solicitud['estado'] === 'pendiente'
                ) {
                    throw new ErrorHttp('Ya hay una solicitud pendiente. El personal la revisará.');
                }
            }
            $estado['solicitudes'][] = [
                'id' => Registros::identificador(),
                'sesion_id' => $sesion['id'],
                'familia_id' => $familia,
                'nino_nombre' => $sesion['nino_nombre'],
                'minutos' => 15,
                'estado' => 'pendiente',
                'creado_en' => Registros::ahora(),
            ];
            Registros::actividad(
                $estado,
                $sesion['nino_nombre'] . ' · la familia solicita 15 minutos más',
            );
        });
    }

    public function salir(string $plan): void
    {
        unset($_SESSION['familia'][$plan]);
    }

    private function identificador(string $plan): string
    {
        if (!$this->tieneSesion($plan)) {
            throw new ErrorHttp('Inicia sesión para ver a tu familia.', 401);
        }
        return $_SESSION['familia'][$plan];
    }

    private function autenticar(string $plan, string $familia): void
    {
        session_regenerate_id(true);
        $_SESSION['familia'][$plan] = $familia;
    }
}
