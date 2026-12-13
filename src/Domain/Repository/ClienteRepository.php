<?php

declare(strict_types=1);

namespace KoraSport\Domain\Repository;

use KoraSport\Domain\Model\Cliente;

/** Puerto de salida: persistencia de clientes. */
interface ClienteRepository
{
    /** @return Cliente[] del más reciente al más antiguo */
    public function listar(): array;

    /** @return Cliente[] ordenados por nombre */
    public function listarPorNombre(): array;

    public function buscarPorId(int $id): ?Cliente;

    public function buscarPorCorreo(string $correo): ?Cliente;

    public function registrar(Cliente $cliente): int;

    public function actualizar(Cliente $cliente): void;

    /** @throws \KoraSport\Domain\Exception\ClienteConPedidosException */
    public function eliminar(int $id): bool;

    public function contar(): int;
}
