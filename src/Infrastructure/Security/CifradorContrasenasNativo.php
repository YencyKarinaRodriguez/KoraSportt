<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Security;

use KoraSport\Application\Port\CifradorContrasenas;

/** Adaptador: usa password_hash / password_verify de PHP (bcrypt). */
final class CifradorContrasenasNativo implements CifradorContrasenas
{
    public function cifrar(string $contrasena): string
    {
        return password_hash($contrasena, PASSWORD_DEFAULT);
    }

    public function verificar(string $contrasena, string $hash): bool
    {
        return password_verify($contrasena, $hash);
    }
}
