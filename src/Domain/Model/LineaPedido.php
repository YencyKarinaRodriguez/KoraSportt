<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/** Un producto (en una talla) dentro de un pedido o de una venta. */
final class LineaPedido
{
    public function __construct(
        public readonly int $inventarioId,
        public readonly int $cantidad,
        public readonly float $precioUnitario,
        public readonly float $subtotal,
        public readonly ?string $nombreProducto = null,
        public readonly ?string $referencia = null,
        public readonly ?string $talla = null
    ) {
    }

    /** Crea la línea con el precio vigente del producto y calcula el subtotal. */
    public static function desdeItem(ItemInventario $item, int $cantidad): self
    {
        return new self(
            $item->inventarioId,
            $cantidad,
            $item->precioVenta,
            $item->precioVenta * $cantidad,
            $item->nombreProducto,
            $item->referencia,
            $item->talla
        );
    }
}
