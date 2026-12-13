<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http;

/** Alerta que se muestra al usuario (success, danger, info...). */
final class Mensaje
{
    public function __construct(
        public readonly string $tipo,
        public readonly string $texto
    ) {
    }

    public static function exito(string $texto): self
    {
        return new self('success', $texto);
    }

    public static function error(string $texto): self
    {
        return new self('danger', $texto);
    }
}
