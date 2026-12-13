<?php

declare(strict_types=1);

namespace KoraSport\Application\Cliente;

/** Datos del formulario "Crear una cuenta" de la tienda. */
final class RegistroClienteComando
{
    public function __construct(
        public readonly string $nombre,
        public readonly string $telefono,
        public readonly string $direccion,
        public readonly string $correo,
        public readonly string $contrasena,
        public readonly string $confirmacion
    ) {
    }
}
