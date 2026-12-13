<?php

declare(strict_types=1);

namespace KoraSport\Application\Panel;

use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Domain\Repository\ClienteRepository;
use KoraSport\Domain\Repository\PedidoRepository;
use KoraSport\Domain\Repository\ProductoRepository;
use KoraSport\Domain\Repository\VentaRepository;

final class ObtenerResumenPanel
{
    public function __construct(
        private readonly ProductoRepository $productos,
        private readonly ClienteRepository $clientes,
        private readonly PedidoRepository $pedidos,
        private readonly VentaRepository $ventas
    ) {
    }

    public function ejecutar(): ResumenPanel
    {
        return new ResumenPanel(
            $this->productos->contarActivos(),
            $this->clientes->contar(),
            $this->pedidos->contarPorEstado(EstadoPedido::PENDIENTE),
            $this->ventas->totalAcumulado()
        );
    }
}
