<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

final class Categoria
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre
    ) {
    }
}
