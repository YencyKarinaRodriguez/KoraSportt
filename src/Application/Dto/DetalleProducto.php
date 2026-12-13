<?php

declare(strict_types=1);

namespace KoraSport\Application\Dto;

use KoraSport\Domain\Model\ImagenProducto;
use KoraSport\Domain\Model\Producto;
use KoraSport\Domain\Model\TallaInventario;

/** Producto junto con sus fotografías y su inventario por talla. */
final class DetalleProducto
{
    /**
     * @param ImagenProducto[]  $imagenes
     * @param TallaInventario[] $tallas
     */
    public function __construct(
        public readonly Producto $producto,
        public readonly array $imagenes,
        public readonly array $tallas = []
    ) {
    }

    public function totalExistencias(): int
    {
        return array_sum(array_map(
            static fn (TallaInventario $t): int => $t->cantidadDisponible,
            $this->tallas
        ));
    }

    /** @return TallaInventario[] */
    public function tallasDisponibles(): array
    {
        return array_values(array_filter(
            $this->tallas,
            static fn (TallaInventario $t): bool => $t->estaDisponible()
        ));
    }
}
