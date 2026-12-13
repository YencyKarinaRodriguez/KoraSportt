<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

use KoraSport\Domain\Exception\ReglaDeNegocioException;

/**
 * Existencias de un producto en una talla concreta (HU02).
 * Corresponde a una fila de la tabla "inventario".
 */
final class TallaInventario
{
    public const LONGITUD_MAXIMA_TALLA = 10;

    public function __construct(
        public readonly string $talla,
        public readonly int $cantidadDisponible,
        public readonly ?int $inventarioId = null
    ) {
    }

    /**
     * Crea una talla a partir de lo que se escribe en el formulario de productos.
     * Acepta tallas como "38", "38EUR" o "7.5".
     */
    public static function desdeFormulario(string $talla, string $cantidad): self
    {
        $talla = trim($talla);
        $cantidad = trim($cantidad);

        $tallaValida = $talla !== ''
            && preg_match('/^[a-zA-Z0-9]+([.,][a-zA-Z0-9]+)*$/', $talla) === 1
            && strlen($talla) <= self::LONGITUD_MAXIMA_TALLA;

        if (!$tallaValida || $cantidad === '' || !ctype_digit($cantidad)) {
            throw new ReglaDeNegocioException('Verifica que cada talla tenga una cantidad válida.');
        }

        return new self($talla, (int) $cantidad);
    }

    public function estaDisponible(): bool
    {
        return $this->cantidadDisponible > 0;
    }

    /** Clave para detectar tallas repetidas sin importar mayúsculas. */
    public function clave(): string
    {
        return strtolower($this->talla);
    }
}
