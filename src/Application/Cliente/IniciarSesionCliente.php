<?php

declare(strict_types=1);

namespace KoraSport\Application\Cliente;

use KoraSport\Application\Port\CifradorContrasenas;
use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Model\Correo;
use KoraSport\Domain\Repository\ClienteRepository;

/** Caso de uso HU06: inicio de sesión del cliente en la tienda. */
final class IniciarSesionCliente
{
    public function __construct(
        private readonly ClienteRepository $clientes,
        private readonly CifradorContrasenas $cifrador
    ) {
    }

    public function ejecutar(string $correo, string $contrasena): Cliente
    {
        $correo = Correo::normalizar($correo);

        if ($correo === '' || $contrasena === '') {
            throw new ReglaDeNegocioException('Ingresa tu correo y contraseña.');
        }

        $cliente = $this->clientes->buscarPorCorreo($correo);

        $credencialesValidas = $cliente !== null
            && $cliente->passwordHash !== null
            && $this->cifrador->verificar($contrasena, $cliente->passwordHash);

        if (!$credencialesValidas) {
            // Mismo mensaje en ambos casos para no revelar qué correos existen
            throw new ReglaDeNegocioException('Correo o contraseña incorrectos.');
        }

        return $cliente;
    }
}
