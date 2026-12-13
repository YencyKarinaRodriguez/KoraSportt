<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/**
 * Estados por los que pasa un pedido (HU03).
 * Los estados "entregado" y "cancelado" son finales.
 */
enum EstadoPedido: string
{
    case PENDIENTE = 'pendiente';
    case EN_PREPARACION = 'en_preparacion';
    case ENVIADO = 'enviado';
    case ENTREGADO = 'entregado';
    case CANCELADO = 'cancelado';

    public function esFinal(): bool
    {
        return $this === self::ENTREGADO || $this === self::CANCELADO;
    }

    public function etiqueta(): string
    {
        return match ($this) {
            self::PENDIENTE => 'Pendiente',
            self::EN_PREPARACION => 'En preparación',
            self::ENVIADO => 'Enviado',
            self::ENTREGADO => 'Entregado',
            self::CANCELADO => 'Cancelado',
        };
    }

    /** Color de la etiqueta (badge) de Bootstrap que se usa en la interfaz. */
    public function color(): string
    {
        return match ($this) {
            self::PENDIENTE => 'warning',
            self::EN_PREPARACION => 'info',
            self::ENVIADO => 'primary',
            self::ENTREGADO => 'success',
            self::CANCELADO => 'danger',
        };
    }
}
