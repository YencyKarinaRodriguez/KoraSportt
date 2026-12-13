<?php

declare(strict_types=1);

namespace KoraSport\Application\Pedido;

use KoraSport\Application\Port\Transaccion;
use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Domain\Model\DatosEntrega;
use KoraSport\Domain\Model\LineaPedido;
use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Repository\ClienteRepository;
use KoraSport\Domain\Repository\InventarioRepository;
use KoraSport\Domain\Repository\PedidoRepository;

/**
 * Caso de uso compartido por el panel (módulo Pedidos) y la tienda (Finalizar compra):
 * valida existencias, calcula el total, registra el pedido y descuenta el inventario
 * (HU02 criterios 3-4, HU09 criterios 6-7). Todo ocurre en una única transacción.
 */
final class RegistrarPedido
{
    public function __construct(
        private readonly PedidoRepository $pedidos,
        private readonly InventarioRepository $inventario,
        private readonly ClienteRepository $clientes,
        private readonly Transaccion $transaccion
    ) {
    }

    /**
     * @param LineaSolicitada[] $solicitud
     * @return int número del pedido creado
     */
    public function ejecutar(int $clienteId, array $solicitud, ?DatosEntrega $entrega = null): int
    {
        if ($clienteId <= 0) {
            throw new ReglaDeNegocioException('Debes seleccionar un cliente.');
        }

        if (count($solicitud) === 0) {
            throw new ReglaDeNegocioException('Debes agregar al menos un producto al pedido.');
        }

        return $this->transaccion->ejecutar(function () use ($clienteId, $solicitud, $entrega): int {
            if ($this->clientes->buscarPorId($clienteId) === null) {
                throw new ReglaDeNegocioException('El cliente seleccionado no existe.');
            }

            $pedido = Pedido::nuevo($clienteId, $this->reservarLineas($solicitud), $entrega);
            $pedidoId = $this->pedidos->registrar($pedido);

            foreach ($pedido->lineas as $linea) {
                if (!$this->inventario->descontar($linea->inventarioId, $linea->cantidad)) {
                    throw new ReglaDeNegocioException('No fue posible actualizar el inventario.');
                }
            }

            return $pedidoId;
        });
    }

    /**
     * Bloquea cada ítem del inventario y verifica que alcancen las unidades.
     *
     * @param LineaSolicitada[] $solicitud
     * @return LineaPedido[]
     */
    private function reservarLineas(array $solicitud): array
    {
        $lineas = [];

        foreach ($solicitud as $solicitada) {
            if ($solicitada->inventarioId <= 0 || $solicitada->cantidad <= 0) {
                throw new ReglaDeNegocioException('Selecciona correctamente los productos y sus cantidades.');
            }

            if (isset($lineas[$solicitada->inventarioId])) {
                throw new ReglaDeNegocioException(
                    'No repitas el mismo producto y talla. Modifica la cantidad en una sola fila.'
                );
            }

            $item = $this->inventario->bloquearItem($solicitada->inventarioId);

            if ($item === null) {
                throw new ReglaDeNegocioException('Uno de los productos seleccionados no está disponible.');
            }

            if (!$item->alcanzaPara($solicitada->cantidad)) {
                throw new ReglaDeNegocioException(sprintf(
                    'No hay suficientes unidades de %s talla %s. Disponibles: %d',
                    $item->nombreProducto,
                    $item->talla,
                    $item->cantidadDisponible
                ));
            }

            $lineas[$solicitada->inventarioId] = LineaPedido::desdeItem($item, $solicitada->cantidad);
        }

        return array_values($lineas);
    }
}
