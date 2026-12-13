<?php

declare(strict_types=1);

namespace KoraSport\Application\Producto;

use KoraSport\Application\Dto\ArchivoSubido;

/**
 * Datos del formulario de productos (registro o edición), tal como llegan.
 * Las validaciones se hacen en el caso de uso GuardarProducto.
 */
final class GuardarProductoComando
{
    /**
     * @param array<int, array{talla: string, cantidad: string}> $tallas
     * @param int[]          $imagenesEliminar
     * @param ArchivoSubido[] $archivos
     */
    public function __construct(
        public readonly bool $esActualizacion,
        public readonly int $productoId,
        public readonly string $nombre,
        public readonly string $referencia,
        public readonly int $categoriaId,
        public readonly string $genero,
        public readonly string $descripcion,
        public readonly string $precioCompra,
        public readonly string $precioVenta,
        public readonly array $tallas,
        public readonly array $imagenesEliminar,
        public readonly array $archivos
    ) {
    }
}
