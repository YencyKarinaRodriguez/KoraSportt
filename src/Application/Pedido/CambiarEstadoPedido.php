<?php

declare(strict_types=1);

namespace KoraSport\Application\Pedido;

use KoraSport\Application\Port\Transaccion;
use KoraSport\Domain\Exception\RecursoNoEncontradoException;
use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Repository\InventarioRepository;
use KoraSport\Domain\Repository\PedidoRepository;
use KoraSport\Domain\Repository\VentaRepository;

/**
 * Caso de uso HU03 + HU04 + HU05:
 *  - cancelado  -> devuelve las unidades al inventario.
 *  - entregado  -> registra automáticamente la venta con sus productos.
 */
final class CambiarEstadoPedido
{
    public function __construct(
        private readonly PedidoRepository $pedidos,
        private readonly InventarioRepository $inventario,
        private readonly VentaRepository $ventas,
        private readonly Transaccion $transaccion
    ) {
    }

    public function ejecutar(int $pedidoId, string $estadoSolicitado): EstadoPedido
    {
        $nuevoEstado = EstadoPedido::tryFrom($estadoSolicitado);

        if ($pedidoId <= 0 || $nuevoEstado === null) {
            throw new ReglaDeNegocioException('Los datos del pedido no son válidos.');
        }

        $this->transaccion->ejecutar(function () use ($pedidoId, $nuevoEstado): void {
            $pedido = $this->pedidos->bloquear($pedidoId)
                ?? throw new RecursoNoEncontradoException('El pedido no existe.');

            $pedido->validarCambioA($nuevoEstado);

            match ($nuevoEstado) {
                EstadoPedido::CANCELADO => $this->inventario->devolverExistenciasDePedido($pedidoId),
                EstadoPedido::ENTREGADO => $this->registrarVenta($pedido),
                default => null,
            };

            $this->pedidos->actualizarEstado($pedidoId, $nuevoEstado);
        });

        return $nuevoEstado;
    }

    private function registrarVenta(Pedido $pedido): void
    {
        $pedidoId = (int) $pedido->id;

        if ($this->pedidos->contarLineas($pedidoId) === 0) {
            throw new ReglaDeNegocioException('No se puede entregar un pedido sin productos.');
        }

        $ventaId = $this->ventas->registrarDesdePedido($pedido);

        if ($this->ventas->copiarDetallesDePedido($ventaId, $pedidoId) === 0) {
            throw new ReglaDeNegocioException('No fue posible copiar los productos a la venta.');
        }
    }
}
