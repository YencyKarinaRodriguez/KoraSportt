<?php

declare(strict_types=1);

namespace KoraSport\Domain\Repository;

use KoraSport\Domain\Model\ImagenProducto;

/** Puerto de salida: registros de fotografías de los productos. */
interface ImagenProductoRepository
{
    /** @return ImagenProducto[] ordenadas por "orden" */
    public function listarPorProducto(int $productoId): array;

    /**
     * @param int[] $productosIds
     * @return array<int, ImagenProducto[]> fotografías agrupadas por id de producto
     */
    public function listarPorProductos(array $productosIds): array;

    public function agregar(int $productoId, string $nombreArchivo, string $ruta, int $orden): void;

    public function eliminar(int $imagenId, int $productoId): void;

    /** Vuelve a numerar el orden 1, 2, 3... */
    public function reordenar(int $productoId): void;
}
