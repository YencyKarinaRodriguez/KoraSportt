<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Domain\Model\LineaPedido;
use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Repository\PedidoRepository;

final class MySqlPedidoRepository implements PedidoRepository
{
    public function __construct(private readonly BaseDeDatos $bd)
    {
    }

    public function registrar(Pedido $pedido): int
    {
        $entrega = $pedido->entrega;

        $pedidoId = $this->bd->insertar(
            "INSERT INTO pedidos
                (cliente_id, direccion_entrega, ciudad_entrega, metodo_pago, fecha_pedido, estado, total)
             VALUES (?, ?, ?, ?, NOW(), ?, ?)",
            [
                $pedido->clienteId,
                $entrega?->direccion,
                $entrega?->ciudad->nombre,
                $entrega?->metodoPago->value,
                $pedido->estado->value,
                $pedido->total,
            ]
        );

        foreach ($pedido->lineas as $linea) {
            $this->bd->ejecutar(
                'INSERT INTO detalle_pedidos (pedido_id, inventario_id, cantidad, precio_unitario, subtotal)
                 VALUES (?, ?, ?, ?, ?)',
                [$pedidoId, $linea->inventarioId, $linea->cantidad, $linea->precioUnitario, $linea->subtotal]
            );
        }

        return $pedidoId;
    }

    public function bloquear(int $pedidoId): ?Pedido
    {
        $fila = $this->bd->primero(
            'SELECT id, cliente_id, estado, total FROM pedidos WHERE id = ? FOR UPDATE',
            [$pedidoId]
        );

        return $fila === null ? null : self::mapear($fila);
    }

    public function contarLineas(int $pedidoId): int
    {
        return (int) $this->bd->escalar('SELECT COUNT(*) FROM detalle_pedidos WHERE pedido_id = ?', [$pedidoId]);
    }

    public function actualizarEstado(int $pedidoId, EstadoPedido $estado): void
    {
        $this->bd->ejecutar('UPDATE pedidos SET estado = ? WHERE id = ?', [$estado->value, $pedidoId]);
    }

    public function listar(): array
    {
        $filas = $this->bd->consultar(
            'SELECT
                p.id, p.cliente_id, p.fecha_pedido, p.estado, p.total,
                p.direccion_entrega, p.ciudad_entrega, p.metodo_pago,
                c.nombre AS cliente,
                c.telefono,
                COUNT(d.id) AS cantidad_productos
             FROM pedidos p
             INNER JOIN clientes c ON p.cliente_id = c.id
             LEFT JOIN detalle_pedidos d ON p.id = d.pedido_id
             GROUP BY p.id, p.cliente_id, p.fecha_pedido, p.estado, p.total,
                      p.direccion_entrega, p.ciudad_entrega, p.metodo_pago, c.nombre, c.telefono
             ORDER BY p.id DESC'
        );

        $lineas = $this->lineasDeTodosLosPedidos();

        return array_map(
            static fn (array $f): Pedido => self::mapear($f, $lineas[(int) $f['id']] ?? []),
            $filas
        );
    }

    public function buscarDeCliente(int $pedidoId, int $clienteId): ?Pedido
    {
        $fila = $this->bd->primero(
            'SELECT
                pe.id, pe.cliente_id, pe.direccion_entrega, pe.ciudad_entrega,
                pe.metodo_pago, pe.total, pe.estado, pe.fecha_pedido,
                c.nombre AS cliente,
                c.telefono
             FROM pedidos pe
             INNER JOIN clientes c ON c.id = pe.cliente_id
             WHERE pe.id = ? AND pe.cliente_id = ?
             LIMIT 1',
            [$pedidoId, $clienteId]
        );

        if ($fila === null) {
            return null;
        }

        return self::mapear($fila, $this->lineas($pedidoId));
    }

    public function contarPorEstado(EstadoPedido $estado): int
    {
        return (int) $this->bd->escalar('SELECT COUNT(*) FROM pedidos WHERE estado = ?', [$estado->value]);
    }

    private const SELECT_LINEAS =
        'SELECT dp.pedido_id, dp.inventario_id, dp.cantidad, dp.precio_unitario, dp.subtotal,
                p.nombre, p.referencia, t.nombre AS talla
         FROM detalle_pedidos dp
         INNER JOIN inventario i ON i.id = dp.inventario_id
         INNER JOIN productos p ON p.id = i.producto_id
         INNER JOIN tallas t ON t.id = i.talla_id ';

    /** @return LineaPedido[] */
    private function lineas(int $pedidoId): array
    {
        $filas = $this->bd->consultar(self::SELECT_LINEAS . 'WHERE dp.pedido_id = ? ORDER BY dp.id', [$pedidoId]);

        return array_map([self::class, 'mapearLinea'], $filas);
    }

    /**
     * Líneas de todos los pedidos en una sola consulta, agrupadas por pedido.
     *
     * @return array<int, LineaPedido[]>
     */
    private function lineasDeTodosLosPedidos(): array
    {
        $agrupadas = [];

        foreach ($this->bd->consultar(self::SELECT_LINEAS . 'ORDER BY dp.pedido_id, dp.id') as $fila) {
            $agrupadas[(int) $fila['pedido_id']][] = self::mapearLinea($fila);
        }

        return $agrupadas;
    }

    /** @param array<string, mixed> $f */
    private static function mapearLinea(array $f): LineaPedido
    {
        return new LineaPedido(
            (int) $f['inventario_id'],
            (int) $f['cantidad'],
            (float) $f['precio_unitario'],
            (float) $f['subtotal'],
            (string) $f['nombre'],
            (string) $f['referencia'],
            (string) $f['talla']
        );
    }

    /**
     * @param array<string, mixed> $f
     * @param LineaPedido[]        $lineas
     */
    private static function mapear(array $f, array $lineas = []): Pedido
    {
        return new Pedido(
            (int) $f['id'],
            (int) $f['cliente_id'],
            EstadoPedido::from((string) $f['estado']),
            (float) $f['total'],
            $lineas,
            null,
            isset($f['fecha_pedido']) ? (string) $f['fecha_pedido'] : null,
            isset($f['cliente']) ? (string) $f['cliente'] : null,
            isset($f['telefono']) ? (string) $f['telefono'] : null,
            isset($f['direccion_entrega']) ? (string) $f['direccion_entrega'] : null,
            isset($f['ciudad_entrega']) ? (string) $f['ciudad_entrega'] : null,
            isset($f['metodo_pago']) ? (string) $f['metodo_pago'] : null,
            (int) ($f['cantidad_productos'] ?? count($lineas))
        );
    }
}
