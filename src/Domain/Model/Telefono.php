<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

use KoraSport\Domain\Exception\ReglaDeNegocioException;

/** Objeto de valor: teléfono colombiano de exactamente 10 dígitos (HU06). */
final class Telefono
{
    private function __construct(public readonly string $valor)
    {
    }

    public static function crear(string $valor): self
    {
        $valor = trim($valor);

        if (!preg_match('/^[0-9]{10}$/', $valor)) {
            throw new ReglaDeNegocioException('El teléfono debe contener exactamente 10 dígitos.');
        }

        return new self($valor);
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}
