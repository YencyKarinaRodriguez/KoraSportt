<?php

declare(strict_types=1);

namespace KoraSport\Domain\Repository;

use KoraSport\Domain\Model\Producto;

/** Puerto de salida: persistencia de productos. */
interface ProductoRepository
{
    /** @return Producto[] activos, del más reciente al más antiguo, con categoría, existencias e imagen principal */
    public function listarActivos(): array;

    public function buscarActivo(int $id): ?Producto;

    public function existeActivo(int $id): bool;

    /** @throws \KoraSport\Domain\Exception\ReferenciaDuplicadaException */
    public function registrar(Producto $producto): int;

    /** @throws \KoraSport\Domain\Exception\ReferenciaDuplicadaException */
    public function actualizar(Producto $producto): void;

    /** Eliminación lógica: el producto deja de mostrarse pero conserva su historial. */
    public function desactivar(int $id): bool;

    public function contarActivos(): int;
}
