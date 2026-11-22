<?php
declare(strict_types=1);
namespace Playlandia\Repositories;

interface RepositorioEstado
{
    public function consultar(string $plan): array;

    /** La operación recibe el estado por referencia. Una excepción cancela el guardado. */
    public function transaccion(string $plan, callable $operacion): mixed;
}
