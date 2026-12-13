<?php

declare(strict_types=1);

namespace KoraSport\Application\Tienda;

use KoraSport\Application\Pedido\LineaSolicitada;
use KoraSport\Application\Port\AlmacenCarrito;
use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Domain\Repository\InventarioRepository;

/**
 * Caso de uso HU08: carrito de compras.
 * Guarda pares "id de inventario => cantidad" y siempre valida contra las existencias.
 */
final class Carrito
{
    public function __construct(
        private readonly AlmacenCarrito $almacen,
        private readonly InventarioRepository $inventario
    ) {
    }

    public function agregar(int $productoId, string $talla, ?int $cantidad): void
    {
        $talla = trim($talla);

        if ($productoId <= 0 || $talla === '' || $cantidad === null || $cantidad < 1) {
            throw new ReglaDeNegocioException('Selecciona una talla y una cantidad válida.');
        }

        $item = $this->inventario->buscarItemPorTalla($productoId, $talla)
            ?? throw new ReglaDeNegocioException('No encontramos esa talla para el producto seleccionado.');

        $items = $this->almacen->obtener();
        $nuevaCantidad = ($items[$item->inventarioId] ?? 0) + $cantidad;

        if (!$item->estaDisponible() || !$item->alcanzaPara($nuevaCantidad)) {
            throw new ReglaDeNegocioException(
                'No hay suficientes unidades disponibles. Existencias: ' . $item->cantidadDisponible
            );
        }

        $items[$item->inventarioId] = $nuevaCantidad;
        $this->almacen->guardar($items);
    }

    /** Cambia la talla y/o la cantidad de un producto que ya está en el carrito. */
    public function editar(int $inventarioAnterior, int $productoId, int $nuevoInventario, ?int $cantidad): void
    {
        $items = $this->almacen->obtener();

        if (
            !isset($items[$inventarioAnterior])
            || $productoId <= 0
            || $nuevoInventario <= 0
            || $cantidad === null
            || $cantidad < 1
        ) {
            throw new ReglaDeNegocioException('Verifica la talla y la cantidad seleccionadas.');
        }

        $item = $this->inventario->buscarItemDeProducto($nuevoInventario, $productoId)
            ?? throw new ReglaDeNegocioException('La talla seleccionada no es válida.');

        // Si cambia a una talla que ya estaba en el carrito, se suman las cantidades
        $cantidadExistente = $nuevoInventario !== $inventarioAnterior ? ($items[$nuevoInventario] ?? 0) : 0;
        $nuevaCantidad = $cantidadExistente + $cantidad;

        if (!$item->estaDisponible() || !$item->alcanzaPara($nuevaCantidad)) {
            throw new ReglaDeNegocioException(
                'No hay suficientes unidades para esa talla. Existencias: ' . $item->cantidadDisponible
            );
        }

        unset($items[$inventarioAnterior]);
        $items[$nuevoInventario] = $nuevaCantidad;
        $this->almacen->guardar($items);
    }

    public function eliminar(int $inventarioId): void
    {
        $items = $this->almacen->obtener();

        if (!isset($items[$inventarioId])) {
            throw new ReglaDeNegocioException('No se encontró el producto en el carrito.');
        }

        unset($items[$inventarioId]);
        $this->almacen->guardar($items);
    }

    /**
     * Devuelve el carrito sincronizado con el inventario actual: quita productos
     * agotados o desactivados y ajusta cantidades que superan las existencias.
     */
    public function contenido(): ContenidoCarrito
    {
        $items = $this->almacen->obtener();
        $lineas = [];

        foreach ($items as $inventarioId => $cantidad) {
            $item = $this->inventario->buscarItem((int) $inventarioId);

            if ($item === null || !$item->estaDisponible()) {
                unset($items[$inventarioId]);
                continue;
            }

            $cantidad = min((int) $cantidad, $item->cantidadDisponible);
            $items[$inventarioId] = $cantidad;

            $lineas[] = new LineaCarrito(
                $item,
                $cantidad,
                $this->inventario->tallasDeProducto($item->productoId, true)
            );
        }

        $this->almacen->guardar($items);

        return new ContenidoCarrito($lineas);
    }

    /** Total con los precios vigentes (se usa antes de confirmar la compra). */
    public function totalEstimado(): float
    {
        $total = 0.0;

        foreach ($this->lineasParaPedido() as $linea) {
            $item = $this->inventario->buscarItem($linea->inventarioId)
                ?? throw new ReglaDeNegocioException('Uno de los productos de tu carrito ya no está disponible.');

            $total += $linea->cantidad * $item->precioVenta;
        }

        return $total;
    }

    /** @return LineaSolicitada[] */
    public function lineasParaPedido(): array
    {
        $lineas = [];

        foreach ($this->almacen->obtener() as $inventarioId => $cantidad) {
            $cantidad = filter_var($cantidad, FILTER_VALIDATE_INT);

            if ((int) $inventarioId <= 0 || $cantidad === false || $cantidad < 1) {
                throw new ReglaDeNegocioException('Hay un producto con información inválida en el carrito.');
            }

            $lineas[] = new LineaSolicitada((int) $inventarioId, $cantidad);
        }

        return $lineas;
    }

    public function cantidadDeArticulos(): int
    {
        return (int) array_sum($this->almacen->obtener());
    }

    public function estaVacio(): bool
    {
        return count($this->almacen->obtener()) === 0;
    }

    public function vaciar(): void
    {
        $this->almacen->guardar([]);
    }
}
