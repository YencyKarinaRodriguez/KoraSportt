<?php

declare(strict_types=1);

namespace KoraSport\Application\Port;

/** Puerto de salida: cifrado seguro de contraseñas. */
interface CifradorContrasenas
{
    public function cifrar(string $contrasena): string;

    public function verificar(string $contrasena, string $hash): bool;
}
