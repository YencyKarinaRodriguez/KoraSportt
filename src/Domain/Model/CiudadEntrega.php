<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

use KoraSport\Domain\Exception\ReglaDeNegocioException;

/** Objeto de valor: ciudad donde se entrega un pedido. */
final class CiudadEntrega
{
    public const LONGITUD_MAXIMA = 100;

    /** Formas aceptadas para la ciudad donde se permite pago contraentrega. */
    private const NOMBRES_IBAGUE = ['ibague', 'ibague tolima'];

    private function __construct(public readonly string $nombre)
    {
    }

    public static function crear(string $nombre): self
    {
        $nombre = trim($nombre);

        if ($nombre === '') {
            throw new ReglaDeNegocioException('Debes ingresar la ciudad de entrega.');
        }

        if (mb_strlen($nombre, 'UTF-8') > self::LONGITUD_MAXIMA) {
            throw new ReglaDeNegocioException('La ciudad no puede superar los 100 caracteres.');
        }

        return new self($nombre);
    }

    /**
     * "Ibagué", "IBAGUE", "Ibagué, Tolima" e "ibague tolima" se consideran Ibagué.
     */
    public function esIbague(): bool
    {
        return in_array(self::normalizar($this->nombre), self::NOMBRES_IBAGUE, true);
    }

    private static function normalizar(string $texto): string
    {
        $texto = mb_strtolower(trim($texto), 'UTF-8');
        $texto = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ü'], ['a', 'e', 'i', 'o', 'u', 'u'], $texto);
        // Comas, puntos o guiones cuentan como separadores: "ibague, tolima" -> "ibague tolima"
        $texto = (string) preg_replace('/[^a-z0-9ñ]+/u', ' ', $texto);

        return trim($texto);
    }

    public function __toString(): string
    {
        return $this->nombre;
    }
}
