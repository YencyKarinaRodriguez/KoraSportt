<?php

declare(strict_types=1);

namespace KoraSport\Application\Tienda;

use KoraSport\Domain\Model\ItemInventario;
use KoraSport\Domain\Model\TallaInventario;

/** Un producto dentro del carrito, con las tallas a las que se puede cambiar. */
final class LineaCarrito
{
    /** @param TallaInventario[] $tallasDisponibles */
    public function __construct(
        public readonly ItemInventario $item,
        public readonly int $cantidad,
        public readonly array $tallasDisponibles
    ) {
    }

    public function subtotal(): float
    {
        return $this->cantidad * $this->item->precioVenta;
    }
}
