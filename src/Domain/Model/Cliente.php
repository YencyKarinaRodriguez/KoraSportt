<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/**
 * Cliente de KORA SPORT.
 * Puede crearse desde el panel (sin correo ni contraseña) o desde la tienda (HU06).
 */
final class Cliente
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $nombre,
        public readonly string $telefono,
        public readonly string $direccion,
        public readonly ?string $correo = null,
        public readonly ?string $passwordHash = null,
        public readonly ?string $fechaRegistro = null
    ) {
    }

    public function tieneCuentaEnTienda(): bool
    {
        return $this->correo !== null && $this->passwordHash !== null;
    }
}
