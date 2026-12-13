<?php

declare(strict_types=1);

namespace KoraSport\Application\Venta;

use KoraSport\Domain\Model\Venta;
use KoraSport\Domain\Repository\VentaRepository;

/** Caso de uso HU05: consultar las ventas registradas. */
final class ConsultarVentas
{
    public function __construct(private readonly VentaRepository $ventas)
    {
    }

    /** @return Venta[] */
    public function listar(): array
    {
        return $this->ventas->listar();
    }

    public function cantidad(): int
    {
        return $this->ventas->contar();
    }

    public function totalAcumulado(): float
    {
        return $this->ventas->totalAcumulado();
    }
}
