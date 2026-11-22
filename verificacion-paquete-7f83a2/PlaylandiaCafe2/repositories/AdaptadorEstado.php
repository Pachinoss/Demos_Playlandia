<?php
declare(strict_types=1);
namespace Playlandia\Repositories;

/** Traduce los nombres existentes sin cambiar la tabla ni el documento de la web actual. */
final class AdaptadorEstado
{
    private const CAMPOS = [
        'families' => 'familias',
        'children' => 'ninos',
        'sessions' => 'sesiones',
        'staff' => 'personal',
        'tables' => 'mesas',
        'products' => 'productos',
        'orders' => 'pedidos',
        'items' => 'conceptos',
        'payments' => 'cobros',
        'activity' => 'actividad',
        'familyAccounts' => 'cuentas_familia',
        'familyLoginAttempts' => 'intentos_acceso',
        'extensionRequests' => 'solicitudes',
        'name' => 'nombre',
        'guardian' => 'responsable',
        'phone' => 'telefono',
        'birthDate' => 'fecha_nacimiento',
        'notes' => 'observaciones',
        'createdAt' => 'creado_en',
        'familyId' => 'familia_id',
        'childId' => 'nino_id',
        'childName' => 'nino_nombre',
        'startedAt' => 'entrada',
        'minutes' => 'minutos',
        'endedAt' => 'salida',
        'amount' => 'importe',
        'role' => 'rol',
        'active' => 'activo',
        'number' => 'numero',
        'seats' => 'plazas',
        'price' => 'precio',
        'category' => 'categoria',
        'icon' => 'icono',
        'productId' => 'producto_id',
        'quantity' => 'cantidad',
        'lines' => 'lineas',
        'note' => 'nota',
        'status' => 'estado',
        'tableId' => 'mesa_id',
        'label' => 'descripcion',
        'orderId' => 'pedido_id',
        'sessionId' => 'sesion_id',
        'staffName' => 'empleado_nombre',
        'email' => 'correo',
        'passwordHash' => 'contrasena_hash',
        'source' => 'origen',
        'resolvedAt' => 'resuelta_en',
        'count' => 'intentos',
        'until' => 'hasta',
        'at' => 'momento',
        'text' => 'texto',
        'method' => 'metodo',
    ];

    private const VALORES = [
        'role' => ['admin' => 'responsable', 'employee' => 'empleado'],
        'status' => [
            'pending' => 'pendiente',
            'preparing' => 'preparando',
            'ready' => 'listo',
            'served' => 'servido',
            'approved' => 'aprobada',
            'rejected' => 'rechazada',
            'cancelled' => 'cancelada',
        ],
        'method' => ['cash' => 'efectivo', 'card' => 'tarjeta'],
        'source' => ['client' => 'familia'],
    ];

    public function aEspanol(array $estado): array
    {
        return $this->traducir($estado, false);
    }

    public function aFormatoActual(array $estado): array
    {
        return $this->traducir($estado, true);
    }

    private function traducir(array $datos, bool $inverso): array
    {
        $campos = $inverso ? array_flip(self::CAMPOS) : self::CAMPOS;
        $resultado = [];
        foreach ($datos as $campo => $valor) {
            $destino = $campos[$campo] ?? $campo;
            $original = $inverso ? $destino : $campo;
            if (is_array($valor)) {
                $valor = $this->traducir($valor, $inverso);
            } elseif (isset(self::VALORES[$original]) && is_string($valor)) {
                $opciones = $inverso
                    ? array_flip(self::VALORES[$original])
                    : self::VALORES[$original];
                $valor = $opciones[$valor] ?? $valor;
            }
            $resultado[$destino] = $valor;
        }
        return $resultado;
    }
}
