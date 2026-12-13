<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

final class ImagenProducto
{
    public function __construct(
        public readonly int $id,
        public readonly int $productoId,
        public readonly string $nombreArchivo,
        public readonly string $ruta,
        public readonly int $orden
    ) {
    }
}
