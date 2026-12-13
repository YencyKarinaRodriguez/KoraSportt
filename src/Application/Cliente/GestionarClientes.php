<?php

declare(strict_types=1);

namespace KoraSport\Application\Cliente;

use KoraSport\Domain\Exception\RecursoNoEncontradoException;
use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Model\Telefono;
use KoraSport\Domain\Repository\ClienteRepository;

/** Casos de uso del módulo "Clientes" del panel administrativo. */
final class GestionarClientes
{
    public function __construct(private readonly ClienteRepository $clientes)
    {
    }

    /** @return Cliente[] */
    public function listar(): array
    {
        return $this->clientes->listar();
    }

    public function buscar(int $id): Cliente
    {
        return $this->clientes->buscarPorId($id)
            ?? throw new RecursoNoEncontradoException('El cliente no existe.');
    }

    public function registrar(string $nombre, string $telefono, string $direccion): int
    {
        return $this->clientes->registrar($this->validar(null, $nombre, $telefono, $direccion));
    }

    public function actualizar(int $id, string $nombre, string $telefono, string $direccion): void
    {
        $this->clientes->actualizar($this->validar($id, $nombre, $telefono, $direccion));
    }

    public function eliminar(int $id): void
    {
        if (!$this->clientes->eliminar($id)) {
            throw new RecursoNoEncontradoException('No se encontró el cliente.');
        }
    }

    private function validar(?int $id, string $nombre, string $telefono, string $direccion): Cliente
    {
        $nombre = trim($nombre);
        $direccion = trim($direccion);

        if ($nombre === '' || trim($telefono) === '' || $direccion === '') {
            throw new ReglaDeNegocioException('Todos los campos son obligatorios.');
        }

        return new Cliente($id, $nombre, Telefono::crear($telefono)->valor, $direccion);
    }
}
