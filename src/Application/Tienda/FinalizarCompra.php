<?php

declare(strict_types=1);

namespace KoraSport\Application\Tienda;

use KoraSport\Application\Pedido\RegistrarPedido;
use KoraSport\Domain\Model\DatosEntrega;

/**
 * Caso de uso HU09: el cliente confirma su pedido con dirección, ciudad
 * y método de pago. Reutiliza RegistrarPedido y luego vacía el carrito.
 */
final class FinalizarCompra
{
    public function __construct(
        private readonly Carrito $carrito,
        private readonly RegistrarPedido $registrarPedido
    ) {
    }

    /** @return int número del pedido creado */
    public function ejecutar(int $clienteId, string $direccion, string $ciudad, string $metodoPago): int
    {
        $entrega = DatosEntrega::crear($direccion, $ciudad, $metodoPago);

        $pedidoId = $this->registrarPedido->ejecutar(
            $clienteId,
            $this->carrito->lineasParaPedido(),
            $entrega
        );

        $this->carrito->vaciar();

        return $pedidoId;
    }
}
