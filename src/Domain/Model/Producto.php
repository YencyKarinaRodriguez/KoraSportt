<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/**
 * Entidad principal del catálogo (HU01).
 *
 * Los campos $categoria, $existencias e $imagenPrincipal son datos de lectura
 * que se llenan cuando el producto se consulta para listados.
 */
final class Producto
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $nombre,
        public readonly string $referencia,
        public readonly int $categoriaId,
        public readonly Genero $genero,
        public readonly string $descripcion,
        public readonly float $precioCompra,
        public readonly float $precioVenta,
        public readonly ?string $categoria = null,
        public readonly int $existencias = 0,
        public readonly ?string $imagenPrincipal = null
    ) {
    }

    public function conId(int $id): self
    {
        return new self(
            $id,
            $this->nombre,
            $this->referencia,
            $this->categoriaId,
            $this->genero,
            $this->descripcion,
            $this->precioCompra,
            $this->precioVenta,
            $this->categoria,
            $this->existencias,
            $this->imagenPrincipal
        );
    }

    public function tieneExistencias(): bool
    {
        return $this->existencias > 0;
    }
}
