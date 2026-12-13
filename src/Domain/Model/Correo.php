<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

use KoraSport\Domain\Exception\ReglaDeNegocioException;

/** Objeto de valor: correo electrónico normalizado en minúsculas. */
final class Correo
{
    private function __construct(public readonly string $valor)
    {
    }

    public static function normalizar(string $valor): string
    {
        return strtolower(trim($valor));
    }

    public static function crear(string $valor): self
    {
        $valor = self::normalizar($valor);

        if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            throw new ReglaDeNegocioException('Ingresa un correo electrónico válido.');
        }

        return new self($valor);
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}
