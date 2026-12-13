<?php

declare(strict_types=1);

namespace KoraSport\Domain\Repository;

use KoraSport\Domain\Model\ItemInventario;
use KoraSport\Domain\Model\TallaInventario;

/** Puerto de salida: existencias por producto y talla. */
interface InventarioRepository
{
    /** @return TallaInventario[] */
    public function tallasDeProducto(int $productoId, bool $soloDisponibles = false): array;

    /** Pone en 0 todas las tallas de un producto antes de guardar las nuevas cantidades. */
    public function reiniciarExistencias(int $productoId): void;

    /** Crea la talla si no existe y registra/actualiza su cantidad para el producto. */
    public function guardarTalla(int $productoId, TallaInventario $talla): void;

    public function buscarItem(int $inventarioId): ?ItemInventario;

    public function buscarItemPorTalla(int $productoId, string $talla): ?ItemInventario;

    public function buscarItemDeProducto(int $inventarioId, int $productoId): ?ItemInventario;

    /** Consulta el ítem y lo bloquea hasta terminar la transacción (SELECT ... FOR UPDATE). */
    public function bloquearItem(int $inventarioId): ?ItemInventario;

    /** Descuenta unidades solo si alcanzan; devuelve false si no fue posible. */
    public function descontar(int $inventarioId, int $cantidad): bool;

    /** Devuelve al inventario las unidades de un pedido cancelado (HU04). */
    public function devolverExistenciasDePedido(int $pedidoId): void;

    /** @return ItemInventario[] de productos activos con existencias > 0 */
    public function listarItemsConExistencias(): array;
}
