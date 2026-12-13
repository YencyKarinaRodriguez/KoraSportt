<?php

declare(strict_types=1);

namespace KoraSport\Application\Producto;

use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Domain\Repository\ProductoRepository;

/** Caso de uso: "eliminar" un producto sin perder su historial de pedidos y ventas. */
final class DesactivarProducto
{
    public function __construct(private readonly ProductoRepository $productos)
    {
    }

    public function ejecutar(int $productoId): void
    {
        if ($productoId <= 0) {
            throw new ReglaDeNegocioException('Producto no válido.');
        }

        if (!$this->productos->desactivar($productoId)) {
            throw new ReglaDeNegocioException('No fue posible eliminar el producto.');
        }
    }
}
