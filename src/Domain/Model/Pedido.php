<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

use KoraSport\Domain\Exception\ReglaDeNegocioException;

/** Pedido de un cliente (HU03, HU04, HU09). */
final class Pedido
{
    /** @param LineaPedido[] $lineas */
    public function __construct(
        public readonly ?int $id,
        public readonly int $clienteId,
        public readonly EstadoPedido $estado,
        public readonly float $total,
        public readonly array $lineas = [],
        public readonly ?DatosEntrega $entrega = null,
        public readonly ?string $fecha = null,
        public readonly ?string $clienteNombre = null,
        public readonly ?string $clienteTelefono = null,
        public readonly ?string $direccionEntrega = null,
        public readonly ?string $ciudadEntrega = null,
        public readonly ?string $metodoPago = null,
        public readonly int $cantidadProductos = 0
    ) {
    }

    /**
     * Crea un pedido nuevo en estado pendiente; el total es la suma de las líneas.
     *
     * @param LineaPedido[] $lineas
     */
    public static function nuevo(int $clienteId, array $lineas, ?DatosEntrega $entrega = null): self
    {
        $total = array_sum(array_map(static fn (LineaPedido $l): float => $l->subtotal, $lineas));

        return new self(null, $clienteId, EstadoPedido::PENDIENTE, $total, $lineas, $entrega);
    }

    /** Regla HU03/HU04: un pedido entregado o cancelado ya no se modifica. */
    public function validarCambioA(EstadoPedido $nuevoEstado): void
    {
        if ($this->estado->esFinal()) {
            throw new ReglaDeNegocioException('Este pedido ya está finalizado y no se puede modificar.');
        }

        if ($this->estado === $nuevoEstado) {
            throw new ReglaDeNegocioException('El pedido ya tiene ese estado.');
        }
    }

    public function esContraentrega(): bool
    {
        return $this->metodoPago === MetodoPago::CONTRAENTREGA->value;
    }
}
