<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/**
 * Una unidad vendible: producto + talla + existencias + precio.
 * Es lo que se agrega al carrito y a los pedidos.
 */
final class ItemInventario
{
    public function __construct(
        public readonly int $inventarioId,
        public readonly int $productoId,
        public readonly string $nombreProducto,
        public readonly string $referencia,
        public readonly string $talla,
        public readonly int $cantidadDisponible,
        public readonly float $precioVenta,
        public readonly ?string $imagen = null
    ) {
    }

    public function estaDisponible(): bool
    {
        return $this->cantidadDisponible > 0;
    }

    public function alcanzaPara(int $cantidad): bool
    {
        return $cantidad <= $this->cantidadDisponible;
    }

    public function descripcion(): string
    {
        return $this->nombreProducto . ' - ' . $this->referencia . ' - Talla ' . $this->talla
            . ' (Disponibles: ' . $this->cantidadDisponible . ')';
    }
}
