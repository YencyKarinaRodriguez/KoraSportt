<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

use KoraSport\Domain\Exception\ReglaDeNegocioException;

/**
 * Reglas de contraseña segura (HU06, criterios 4 y 5):
 * mínimo 8 caracteres, mayúscula, minúscula, número y carácter especial.
 */
final class PoliticaContrasena
{
    public const LONGITUD_MINIMA = 8;

    public static function validar(string $contrasena, string $confirmacion): void
    {
        if (!self::esSegura($contrasena)) {
            throw new ReglaDeNegocioException(
                'La contraseña debe tener mínimo 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.'
            );
        }

        if ($contrasena !== $confirmacion) {
            throw new ReglaDeNegocioException('Las contraseñas no coinciden.');
        }
    }

    public static function esSegura(string $contrasena): bool
    {
        return strlen($contrasena) >= self::LONGITUD_MINIMA
            && preg_match('/[A-Z]/', $contrasena) === 1
            && preg_match('/[a-z]/', $contrasena) === 1
            && preg_match('/[0-9]/', $contrasena) === 1
            && preg_match('/[^a-zA-Z0-9]/', $contrasena) === 1;
    }
}
