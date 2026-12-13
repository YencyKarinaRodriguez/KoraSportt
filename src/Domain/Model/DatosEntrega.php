<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

use KoraSport\Domain\Exception\ReglaDeNegocioException;

/**
 * Datos con los que el cliente confirma su pedido (HU09):
 * dirección, ciudad y método de pago.
 */
final class DatosEntrega
{
    public const LONGITUD_MAXIMA_DIRECCION = 200;

    private function __construct(
        public readonly string $direccion,
        public readonly CiudadEntrega $ciudad,
        public readonly MetodoPago $metodoPago
    ) {
    }

    /** Valida en el mismo orden en que se muestran los errores en el formulario. */
    public static function crear(string $direccion, string $ciudad, string $metodoPago): self
    {
        $direccion = trim($direccion);

        if ($direccion === '') {
            throw new ReglaDeNegocioException('Debes ingresar una dirección de entrega.');
        }

        if (mb_strlen($direccion, 'UTF-8') > self::LONGITUD_MAXIMA_DIRECCION) {
            throw new ReglaDeNegocioException('La dirección no puede superar los 200 caracteres.');
        }

        $ciudadEntrega = CiudadEntrega::crear($ciudad);

        $metodo = MetodoPago::tryFrom($metodoPago);

        if ($metodo === null) {
            throw new ReglaDeNegocioException('Debes seleccionar un método de pago válido.');
        }

        // HU09 - criterio 5: contraentrega únicamente en Ibagué
        if ($metodo->esContraentrega() && !$ciudadEntrega->esIbague()) {
            throw new ReglaDeNegocioException('El pago contraentrega está disponible únicamente en Ibagué, Tolima.');
        }

        return new self($direccion, $ciudadEntrega, $metodo);
    }
}
