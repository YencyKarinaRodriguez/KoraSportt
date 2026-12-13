<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/** Venta generada automáticamente cuando un pedido se entrega (HU05). */
final class Venta
{
    /** @param LineaPedido[] $detalles */
    public function __construct(
        public readonly int $id,
        public readonly int $pedidoId,
        public readonly int $clienteId,
        public readonly string $clienteNombre,
        public readonly string $clienteTelefono,
        public readonly string $fecha,
        public readonly float $total,
        public readonly array $detalles = []
    ) {
    }
}
