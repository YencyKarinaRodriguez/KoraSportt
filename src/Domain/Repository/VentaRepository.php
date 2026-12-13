<?php

declare(strict_types=1);

namespace KoraSport\Domain\Repository;

use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Model\Venta;

/** Puerto de salida: ventas generadas a partir de pedidos entregados. */
interface VentaRepository
{
    /** Crea el encabezado de la venta; la BD impide dos ventas para el mismo pedido. */
    public function registrarDesdePedido(Pedido $pedido): int;

    /** Copia los productos del pedido a la venta; devuelve cuántas líneas copió. */
    public function copiarDetallesDePedido(int $ventaId, int $pedidoId): int;

    /** @return Venta[] de la más reciente a la más antigua, con sus detalles */
    public function listar(): array;

    public function contar(): int;

    public function totalAcumulado(): float;
}
