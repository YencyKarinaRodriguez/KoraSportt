<?php

declare(strict_types=1);

namespace KoraSport\Application\Dto;

final class ImagenAlmacenada
{
    public function __construct(
        public readonly string $nombreArchivo,
        public readonly string $ruta
    ) {
    }
}
