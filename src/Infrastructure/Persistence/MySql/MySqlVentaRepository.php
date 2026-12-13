<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use KoraSport\Domain\Model\LineaPedido;
use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Model\Venta;
use KoraSport\Domain\Repository\VentaRepository;

final class MySqlVentaRepository implements VentaRepository
{
    public function __construct(private readonly BaseDeDatos $bd)
    {
    }

    public function registrarDesdePedido(Pedido $pedido): int
    {
        // pedido_id es UNIQUE en la tabla ventas: no puede haber dos ventas por pedido (HU05)
        return $this->bd->insertar(
            'INSERT INTO ventas (pedido_id, cliente_id, fecha_venta, total) VALUES (?, ?, NOW(), ?)',
            [(int) $pedido->id, $pedido->clienteId, $pedido->total]
        );
    }

    public function copiarDetallesDePedido(int $ventaId, int $pedidoId): int
    {
        return $this->bd->ejecutar(
            'INSERT INTO detalle_ventas (venta_id, inventario_id, cantidad, precio_unitario, subtotal)
             SELECT ?, inventario_id, cantidad, precio_unitario, subtotal
             FROM detalle_pedidos
             WHERE pedido_id = ?',
            [$ventaId, $pedidoId]
        );
    }

    public function listar(): array
    {
        $filas = $this->bd->consultar(
            'SELECT v.id, v.pedido_id, v.cliente_id, c.nombre AS cliente, c.telefono, v.fecha_venta, v.total
             FROM ventas v
             INNER JOIN clientes c ON v.cliente_id = c.id
             ORDER BY v.fecha_venta DESC, v.id DESC'
        );

        $detalles = $this->detallesPorVenta();

        return array_map(
            static fn (array $f): Venta => new Venta(
                (int) $f['id'],
                (int) $f['pedido_id'],
                (int) $f['cliente_id'],
                (string) $f['cliente'],
                (string) $f['telefono'],
                (string) $f['fecha_venta'],
                (float) $f['total'],
                $detalles[(int) $f['id']] ?? []
            ),
            $filas
        );
    }

    public function contar(): int
    {
        return (int) $this->bd->escalar('SELECT COUNT(*) FROM ventas');
    }

    public function totalAcumulado(): float
    {
        return (float) $this->bd->escalar('SELECT COALESCE(SUM(total), 0) FROM ventas');
    }

    /**
     * Todos los productos vendidos en una sola consulta (evita una consulta por venta).
     *
     * @return array<int, LineaPedido[]>
     */
    private function detallesPorVenta(): array
    {
        $filas = $this->bd->consultar(
            'SELECT dv.venta_id, dv.inventario_id, dv.cantidad, dv.precio_unitario, dv.subtotal,
                    p.nombre, p.referencia, t.nombre AS talla
             FROM detalle_ventas dv
             INNER JOIN inventario i ON dv.inventario_id = i.id
             INNER JOIN productos p ON i.producto_id = p.id
             INNER JOIN tallas t ON i.talla_id = t.id
             ORDER BY p.nombre, t.nombre'
        );

        $agrupados = [];
        foreach ($filas as $f) {
            $agrupados[(int) $f['venta_id']][] = new LineaPedido(
                (int) $f['inventario_id'],
                (int) $f['cantidad'],
                (float) $f['precio_unitario'],
                (float) $f['subtotal'],
                (string) $f['nombre'],
                (string) $f['referencia'],
                (string) $f['talla']
            );
        }

        return $agrupados;
    }
}
