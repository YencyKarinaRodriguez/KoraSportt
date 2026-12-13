<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use KoraSport\Domain\Model\Categoria;
use KoraSport\Domain\Repository\CategoriaRepository;

final class MySqlCategoriaRepository implements CategoriaRepository
{
    public function __construct(private readonly BaseDeDatos $bd)
    {
    }

    public function listar(): array
    {
        $filas = $this->bd->consultar('SELECT id, nombre FROM categorias ORDER BY nombre');

        return array_map(
            static fn (array $f): Categoria => new Categoria((int) $f['id'], (string) $f['nombre']),
            $filas
        );
    }

    public function existe(int $id): bool
    {
        return $this->bd->primero('SELECT id FROM categorias WHERE id = ?', [$id]) !== null;
    }
}
