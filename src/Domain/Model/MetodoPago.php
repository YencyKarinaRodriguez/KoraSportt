<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/** Métodos de pago ofrecidos en la tienda (HU09, criterio 4 y 5). */
enum MetodoPago: string
{
    case NEQUI = 'Nequi';
    case BANCOLOMBIA = 'Bancolombia';
    case LLAVE_BRE_B = 'Llave Bre-B';
    case CONTRAENTREGA = 'Contraentrega';

    public function etiqueta(): string
    {
        return $this === self::CONTRAENTREGA
            ? 'Pago contraentrega (solo Ibagué)'
            : $this->value;
    }

    public function esContraentrega(): bool
    {
        return $this === self::CONTRAENTREGA;
    }
}
