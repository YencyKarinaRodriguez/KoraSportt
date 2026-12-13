<?php

declare(strict_types=1);

namespace KoraSport\Application\Producto;

use KoraSport\Application\Dto\DetalleProducto;
use KoraSport\Domain\Model\Categoria;
use KoraSport\Domain\Model\Producto;
use KoraSport\Domain\Repository\CategoriaRepository;
use KoraSport\Domain\Repository\ImagenProductoRepository;
use KoraSport\Domain\Repository\InventarioRepository;
use KoraSport\Domain\Repository\ProductoRepository;

/** Consultas de productos para el panel y la tienda (HU01, HU02, HU07). */
final class ConsultarProductos
{
    public function __construct(
        private readonly ProductoRepository $productos,
        private readonly CategoriaRepository $categorias,
        private readonly InventarioRepository $inventario,
        private readonly ImagenProductoRepository $imagenes
    ) {
    }

    /** @return Producto[] */
    public function listarActivos(): array
    {
        return $this->productos->listarActivos();
    }

    /** @return Categoria[] */
    public function categorias(): array
    {
        return $this->categorias->listar();
    }

    /** Producto activo con fotografías y tallas, o null si no existe. */
    public function detalle(int $productoId): ?DetalleProducto
    {
        if ($productoId <= 0) {
            return null;
        }

        $producto = $this->productos->buscarActivo($productoId);

        if ($producto === null) {
            return null;
        }

        return new DetalleProducto(
            $producto,
            $this->imagenes->listarPorProducto($productoId),
            $this->inventario->tallasDeProducto($productoId)
        );
    }

    /**
     * Catálogo de la tienda: productos activos con todas sus fotografías.
     * Las fotos se consultan en una sola consulta para todo el catálogo.
     *
     * @return DetalleProducto[]
     */
    public function catalogo(): array
    {
        $productos = $this->productos->listarActivos();
        $ids = array_map(static fn (Producto $p): int => (int) $p->id, $productos);
        $imagenesPorProducto = $this->imagenes->listarPorProductos($ids);

        return array_map(
            static fn (Producto $p): DetalleProducto => new DetalleProducto($p, $imagenesPorProducto[$p->id] ?? []),
            $productos
        );
    }
}
