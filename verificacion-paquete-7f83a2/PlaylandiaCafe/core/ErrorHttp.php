<?php
declare(strict_types=1);
namespace Playlandia\Core;

final class ErrorHttp extends \RuntimeException
{
    public function __construct(string $mensaje, public readonly int $estado = 422)
    {
        parent::__construct($mensaje);
    }
}
