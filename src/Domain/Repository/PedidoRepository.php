<?php

declare(strict_types=1);

namespace KoraSport\Domain\Repository;

use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Domain\Model\Pedido;

/** Puerto de salida: persistencia de pedidos y su detalle. */
interface PedidoRepository
{
    /** Guarda el pedido con todas sus líneas y devuelve su número. */
    public function registrar(Pedido $pedido): int;

    /** Consulta el pedido bloqueándolo hasta terminar la transacción. */
    public function bloquear(int $pedidoId): ?Pedido;

    public function contarLineas(int $pedidoId): int;

    public function actualizarEstado(int $pedidoId, EstadoPedido $estado): void;

    /** @return Pedido[] con nombre del cliente y cantidad de productos */
    public function listar(): array;

    /** Pedido con sus líneas, solo si pertenece al cliente indicado. */
    public function buscarDeCliente(int $pedidoId, int $clienteId): ?Pedido;

    public function contarPorEstado(EstadoPedido $estado): int;
}
