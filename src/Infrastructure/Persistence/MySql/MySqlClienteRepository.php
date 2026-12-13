<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use KoraSport\Domain\Exception\ClienteConPedidosException;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Repository\ClienteRepository;
use mysqli_sql_exception;

final class MySqlClienteRepository implements ClienteRepository
{
    private const COLUMNAS = 'id, nombre, telefono, direccion, correo, password_hash, fecha_registro';

    public function __construct(private readonly BaseDeDatos $bd)
    {
    }

    public function listar(): array
    {
        return $this->lista('SELECT ' . self::COLUMNAS . ' FROM clientes ORDER BY id DESC');
    }

    public function listarPorNombre(): array
    {
        return $this->lista('SELECT ' . self::COLUMNAS . ' FROM clientes ORDER BY nombre ASC');
    }

    public function buscarPorId(int $id): ?Cliente
    {
        return $this->uno('SELECT ' . self::COLUMNAS . ' FROM clientes WHERE id = ? LIMIT 1', [$id]);
    }

    public function buscarPorCorreo(string $correo): ?Cliente
    {
        return $this->uno('SELECT ' . self::COLUMNAS . ' FROM clientes WHERE correo = ? LIMIT 1', [$correo]);
    }

    public function registrar(Cliente $cliente): int
    {
        return $this->bd->insertar(
            'INSERT INTO clientes (nombre, telefono, direccion, correo, password_hash) VALUES (?, ?, ?, ?, ?)',
            [$cliente->nombre, $cliente->telefono, $cliente->direccion, $cliente->correo, $cliente->passwordHash]
        );
    }

    public function actualizar(Cliente $cliente): void
    {
        $this->bd->ejecutar(
            'UPDATE clientes SET nombre = ?, telefono = ?, direccion = ? WHERE id = ?',
            [$cliente->nombre, $cliente->telefono, $cliente->direccion, (int) $cliente->id]
        );
    }

    public function eliminar(int $id): bool
    {
        try {
            return $this->bd->ejecutar('DELETE FROM clientes WHERE id = ?', [$id]) > 0;
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() === BaseDeDatos::ERROR_RESTRICCION_FORANEA) {
                throw new ClienteConPedidosException();
            }
            throw $error;
        }
    }

    public function contar(): int
    {
        return (int) $this->bd->escalar('SELECT COUNT(*) FROM clientes');
    }

    /** @return Cliente[] */
    private function lista(string $sql): array
    {
        return array_map([self::class, 'mapear'], $this->bd->consultar($sql));
    }

    /** @param list<int|string> $parametros */
    private function uno(string $sql, array $parametros): ?Cliente
    {
        $fila = $this->bd->primero($sql, $parametros);

        return $fila === null ? null : self::mapear($fila);
    }

    /** @param array<string, mixed> $f */
    private static function mapear(array $f): Cliente
    {
        return new Cliente(
            (int) $f['id'],
            (string) $f['nombre'],
            (string) $f['telefono'],
            (string) $f['direccion'],
            $f['correo'] !== null ? (string) $f['correo'] : null,
            $f['password_hash'] !== null ? (string) $f['password_hash'] : null,
            $f['fecha_registro'] !== null ? (string) $f['fecha_registro'] : null
        );
    }
}
