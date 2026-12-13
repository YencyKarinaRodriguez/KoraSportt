<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use KoraSport\Domain\Model\ItemInventario;
use KoraSport\Domain\Model\TallaInventario;
use KoraSport\Domain\Repository\InventarioRepository;

final class MySqlInventarioRepository implements InventarioRepository
{
    /** Columnas comunes para construir un ItemInventario. */
    private const SELECT_ITEM =
        'SELECT
            i.id AS inventario_id,
            i.producto_id,
            i.cantidad_disponible,
            t.nombre AS talla,
            p.nombre,
            p.referencia,
            p.precio_venta,
            (
                SELECT pi.ruta
                FROM producto_imagenes pi
                WHERE pi.producto_id = p.id
                ORDER BY pi.orden, pi.id
                LIMIT 1
            ) AS imagen
         FROM inventario i
         INNER JOIN productos p ON p.id = i.producto_id
         INNER JOIN tallas t ON t.id = i.talla_id ';

    public function __construct(private readonly BaseDeDatos $bd)
    {
    }

    public function tallasDeProducto(int $productoId, bool $soloDisponibles = false): array
    {
        $filas = $this->bd->consultar(
            'SELECT i.id, t.nombre, i.cantidad_disponible
             FROM inventario i
             INNER JOIN tallas t ON i.talla_id = t.id
             WHERE i.producto_id = ?' . ($soloDisponibles ? ' AND i.cantidad_disponible > 0' : '') . '
             ORDER BY t.nombre',
            [$productoId]
        );

        return array_map(
            static fn (array $f): TallaInventario => new TallaInventario(
                (string) $f['nombre'],
                (int) $f['cantidad_disponible'],
                (int) $f['id']
            ),
            $filas
        );
    }

    public function reiniciarExistencias(int $productoId): void
    {
        $this->bd->ejecutar('UPDATE inventario SET cantidad_disponible = 0 WHERE producto_id = ?', [$productoId]);
    }

    public function guardarTalla(int $productoId, TallaInventario $talla): void
    {
        // LAST_INSERT_ID(id) devuelve el id de la talla aunque ya existiera
        $tallaId = $this->bd->insertar(
            'INSERT INTO tallas (nombre) VALUES (?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)',
            [$talla->talla]
        );

        $this->bd->ejecutar(
            'INSERT INTO inventario (producto_id, talla_id, cantidad_disponible)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE cantidad_disponible = VALUES(cantidad_disponible)',
            [$productoId, $tallaId, $talla->cantidadDisponible]
        );
    }

    public function buscarItem(int $inventarioId): ?ItemInventario
    {
        return $this->unItem('WHERE i.id = ? AND p.activo = 1 LIMIT 1', [$inventarioId]);
    }

    public function buscarItemPorTalla(int $productoId, string $talla): ?ItemInventario
    {
        return $this->unItem('WHERE p.id = ? AND t.nombre = ? AND p.activo = 1 LIMIT 1', [$productoId, $talla]);
    }

    public function buscarItemDeProducto(int $inventarioId, int $productoId): ?ItemInventario
    {
        return $this->unItem(
            'WHERE i.id = ? AND p.id = ? AND p.activo = 1 LIMIT 1',
            [$inventarioId, $productoId]
        );
    }

    public function bloquearItem(int $inventarioId): ?ItemInventario
    {
        return $this->unItem('WHERE i.id = ? AND p.activo = 1 FOR UPDATE', [$inventarioId]);
    }

    public function descontar(int $inventarioId, int $cantidad): bool
    {
        return $this->bd->ejecutar(
            'UPDATE inventario
             SET cantidad_disponible = cantidad_disponible - ?
             WHERE id = ? AND cantidad_disponible >= ?',
            [$cantidad, $inventarioId, $cantidad]
        ) === 1;
    }

    public function devolverExistenciasDePedido(int $pedidoId): void
    {
        $this->bd->ejecutar(
            'UPDATE inventario i
             INNER JOIN detalle_pedidos d ON i.id = d.inventario_id
             SET i.cantidad_disponible = i.cantidad_disponible + d.cantidad
             WHERE d.pedido_id = ?',
            [$pedidoId]
        );
    }

    public function listarItemsConExistencias(): array
    {
        $filas = $this->bd->consultar(
            self::SELECT_ITEM . 'WHERE p.activo = 1 AND i.cantidad_disponible > 0 ORDER BY p.nombre, t.nombre'
        );

        return array_map([self::class, 'mapear'], $filas);
    }

    /** @param list<int|string> $parametros */
    private function unItem(string $condicion, array $parametros): ?ItemInventario
    {
        $fila = $this->bd->primero(self::SELECT_ITEM . $condicion, $parametros);

        return $fila === null ? null : self::mapear($fila);
    }

    /** @param array<string, mixed> $f */
    private static function mapear(array $f): ItemInventario
    {
        return new ItemInventario(
            (int) $f['inventario_id'],
            (int) $f['producto_id'],
            (string) $f['nombre'],
            (string) $f['referencia'],
            (string) $f['talla'],
            (int) $f['cantidad_disponible'],
            (float) $f['precio_venta'],
            isset($f['imagen']) ? (string) $f['imagen'] : null
        );
    }
}
