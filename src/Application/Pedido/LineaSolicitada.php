<?php

declare(strict_types=1);

namespace KoraSport\Application\Pedido;

/** Producto (id de inventario) y cantidad que se quieren pedir. */
final class LineaSolicitada
{
    public function __construct(
        public readonly int $inventarioId,
        public readonly int $cantidad
    ) {
    }
}
