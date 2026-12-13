<?php

declare(strict_types=1);

namespace KoraSport\Application\Tienda;

final class ContenidoCarrito
{
    /** @param LineaCarrito[] $lineas */
    public function __construct(public readonly array $lineas)
    {
    }

    public function total(): float
    {
        return array_sum(array_map(static fn (LineaCarrito $l): float => $l->subtotal(), $this->lineas));
    }

    public function estaVacio(): bool
    {
        return count($this->lineas) === 0;
    }
}
