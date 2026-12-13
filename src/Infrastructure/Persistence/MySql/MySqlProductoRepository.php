<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use KoraSport\Domain\Exception\ReferenciaDuplicadaException;
use KoraSport\Domain\Model\Genero;
use KoraSport\Domain\Model\Producto;
use KoraSport\Domain\Repository\ProductoRepository;
use mysqli_sql_exception;

final class MySqlProductoRepository implements ProductoRepository
{
    public function __construct(private readonly BaseDeDatos $bd)
    {
    }

    public function listarActivos(): array
    {
        $filas = $this->bd->consultar(
            'SELECT
                p.id, p.nombre, p.referencia, p.categoria_id, p.genero, p.descripcion,
                p.precio_compra, p.precio_venta,
                c.nombre AS categoria,
                COALESCE((
                    SELECT SUM(i.cantidad_disponible)
                    FROM inventario i
                    WHERE i.producto_id = p.id
                ), 0) AS existencias,
                (
                    SELECT pi.ruta
                    FROM producto_imagenes pi
                    WHERE pi.producto_id = p.id
                    ORDER BY pi.orden, pi.id
                    LIMIT 1
                ) AS imagen
             FROM productos p
             INNER JOIN categorias c ON c.id = p.categoria_id
             WHERE p.activo = 1
             ORDER BY p.id DESC'
        );

        return array_map([self::class, 'mapear'], $filas);
    }

    public function buscarActivo(int $id): ?Producto
    {
        $fila = $this->bd->primero(
            'SELECT p.*, c.nombre AS categoria
             FROM productos p
             INNER JOIN categorias c ON p.categoria_id = c.id
             WHERE p.id = ? AND p.activo = 1',
            [$id]
        );

        return $fila === null ? null : self::mapear($fila);
    }

    public function existeActivo(int $id): bool
    {
        return $this->bd->primero('SELECT id FROM productos WHERE id = ? AND activo = 1', [$id]) !== null;
    }

    public function registrar(Producto $producto): int
    {
        try {
            return $this->bd->insertar(
                'INSERT INTO productos
                    (nombre, referencia, categoria_id, genero, descripcion, precio_compra, precio_venta)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [
                    $producto->nombre,
                    $producto->referencia,
                    $producto->categoriaId,
                    $producto->genero->value,
                    $producto->descripcion,
                    $producto->precioCompra,
                    $producto->precioVenta,
                ]
            );
        } catch (mysqli_sql_exception $error) {
            throw self::traducirError($error);
        }
    }

    public function actualizar(Producto $producto): void
    {
        try {
            $this->bd->ejecutar(
                'UPDATE productos SET
                    nombre = ?, referencia = ?, categoria_id = ?, genero = ?,
                    descripcion = ?, precio_compra = ?, precio_venta = ?
                 WHERE id = ? AND activo = 1',
                [
                    $producto->nombre,
                    $producto->referencia,
                    $producto->categoriaId,
                    $producto->genero->value,
                    $producto->descripcion,
                    $producto->precioCompra,
                    $producto->precioVenta,
                    (int) $producto->id,
                ]
            );
        } catch (mysqli_sql_exception $error) {
            throw self::traducirError($error);
        }
    }

    public function desactivar(int $id): bool
    {
        return $this->bd->ejecutar('UPDATE productos SET activo = 0 WHERE id = ? AND activo = 1', [$id]) > 0;
    }

    public function contarActivos(): int
    {
        return (int) $this->bd->escalar('SELECT COUNT(*) FROM productos WHERE activo = 1');
    }

    private static function traducirError(mysqli_sql_exception $error): \Throwable
    {
        return $error->getCode() === BaseDeDatos::ERROR_CLAVE_DUPLICADA
            ? new ReferenciaDuplicadaException()
            : $error;
    }

    /** @param array<string, mixed> $f */
    private static function mapear(array $f): Producto
    {
        return new Producto(
            (int) $f['id'],
            (string) $f['nombre'],
            (string) $f['referencia'],
            (int) $f['categoria_id'],
            Genero::from((string) $f['genero']),
            (string) ($f['descripcion'] ?? ''),
            (float) $f['precio_compra'],
            (float) $f['precio_venta'],
            isset($f['categoria']) ? (string) $f['categoria'] : null,
            (int) ($f['existencias'] ?? 0),
            isset($f['imagen']) ? (string) $f['imagen'] : null
        );
    }
}
