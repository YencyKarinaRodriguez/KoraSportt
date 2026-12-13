<?php

declare(strict_types=1);

namespace KoraSport\Application\Cliente;

use KoraSport\Application\Port\CifradorContrasenas;
use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Model\Correo;
use KoraSport\Domain\Model\PoliticaContrasena;
use KoraSport\Domain\Model\Telefono;
use KoraSport\Domain\Repository\ClienteRepository;

/** Caso de uso HU06: un cliente crea su cuenta en la tienda virtual. */
final class RegistrarCuentaCliente
{
    public function __construct(
        private readonly ClienteRepository $clientes,
        private readonly CifradorContrasenas $cifrador
    ) {
    }

    public function ejecutar(RegistroClienteComando $datos): int
    {
        $nombre = trim($datos->nombre);
        $direccion = trim($datos->direccion);

        $camposCompletos = $nombre !== ''
            && trim($datos->telefono) !== ''
            && $direccion !== ''
            && trim($datos->correo) !== ''
            && $datos->contrasena !== ''
            && $datos->confirmacion !== '';

        if (!$camposCompletos) {
            throw new ReglaDeNegocioException('Todos los campos son obligatorios.');
        }

        $telefono = Telefono::crear($datos->telefono);
        $correo = Correo::crear($datos->correo);
        PoliticaContrasena::validar($datos->contrasena, $datos->confirmacion);

        if ($this->clientes->buscarPorCorreo($correo->valor) !== null) {
            throw new ReglaDeNegocioException('Este correo ya está registrado. Intenta iniciar sesión.');
        }

        return $this->clientes->registrar(new Cliente(
            null,
            $nombre,
            $telefono->valor,
            $direccion,
            $correo->valor,
            $this->cifrador->cifrar($datos->contrasena)
        ));
    }
}
