<?php

declare(strict_types=1);

namespace KoraSport\Application\Pedido;

use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Model\ItemInventario;
use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Repository\ClienteRepository;
use KoraSport\Domain\Repository\InventarioRepository;
use KoraSport\Domain\Repository\PedidoRepository;

/** Consultas que necesita el módulo de pedidos del panel. */
final class ConsultarPedidos
{
    public function __construct(
        private readonly PedidoRepository $pedidos,
        private readonly ClienteRepository $clientes,
        private readonly InventarioRepository $inventario
    ) {
    }

    /** @return Pedido[] */
    public function listar(): array
    {
        return $this->pedidos->listar();
    }

    /** @return Cliente[] */
    public function clientes(): array
    {
        return $this->clientes->listarPorNombre();
    }

    /** @return ItemInventario[] */
    public function productosConExistencias(): array
    {
        return $this->inventario->listarItemsConExistencias();
    }

    public function pedidoDeCliente(int $pedidoId, int $clienteId): ?Pedido
    {
        return $this->pedidos->buscarDeCliente($pedidoId, $clienteId);
    }
}
