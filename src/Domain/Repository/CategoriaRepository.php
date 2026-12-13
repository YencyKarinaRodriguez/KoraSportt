<?php

declare(strict_types=1);

namespace KoraSport\Domain\Repository;

use KoraSport\Domain\Model\Categoria;

/** Puerto de salida: acceso a las categorías. */
interface CategoriaRepository
{
    /** @return Categoria[] ordenadas por nombre */
    public function listar(): array;

    public function existe(int $id): bool;
}
