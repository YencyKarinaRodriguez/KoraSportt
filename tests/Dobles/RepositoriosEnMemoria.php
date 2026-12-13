<?php

declare(strict_types=1);

namespace KoraSport\Tests\Dobles;

use KoraSport\Application\Dto\ArchivoSubido;
use KoraSport\Application\Dto\ImagenAlmacenada;
use KoraSport\Application\Port\AlmacenCarrito;
use KoraSport\Application\Port\AlmacenImagenes;
use KoraSport\Application\Port\CifradorContrasenas;
use KoraSport\Domain\Exception\ClienteConPedidosException;
use KoraSport\Domain\Exception\ReferenciaDuplicadaException;
use KoraSport\Domain\Model\Categoria;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Domain\Model\ImagenProducto;
use KoraSport\Domain\Model\ItemInventario;
use KoraSport\Domain\Model\LineaPedido;
use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Model\Producto;
use KoraSport\Domain\Model\TallaInventario;
use KoraSport\Domain\Model\Venta;
use KoraSport\Domain\Repository\CategoriaRepository;
use KoraSport\Domain\Repository\ClienteRepository;
use KoraSport\Domain\Repository\ImagenProductoRepository;
use KoraSport\Domain\Repository\InventarioRepository;
use KoraSport\Domain\Repository\PedidoRepository;
use KoraSport\Domain\Repository\ProductoRepository;
use KoraSport\Domain\Repository\VentaRepository;

/*
 * Adaptadores en memoria: implementan los MISMOS puertos que los repositorios MySQL.
 * Así los casos de uso se prueban sin base de datos (beneficio de la arquitectura hexagonal).
 */

final class CategoriasEnMemoria implements CategoriaRepository
{
    public function __construct(private readonly MemoriaBD $bd) {}

    public function listar(): array
    {
        return array_values(array_map(fn ($f) => new Categoria($f['id'], $f['nombre']), $this->bd->categorias));
    }

    public function existe(int $id): bool
    {
        return isset($this->bd->categorias[$id]);
    }
}

final class ProductosEnMemoria implements ProductoRepository
{
    public function __construct(private readonly MemoriaBD $bd) {}

    public function listarActivos(): array
    {
        $activos = array_filter($this->bd->productos, fn ($p) => $p['activo']);
        krsort($activos);
        return array_values(array_map(fn ($p) => $this->aProducto($p), $activos));
    }

    public function buscarActivo(int $id): ?Producto
    {
        $p = $this->bd->productos[$id] ?? null;
        return $p !== null && $p['activo'] ? $this->aProducto($p) : null;
    }

    public function existeActivo(int $id): bool
    {
        return $this->buscarActivo($id) !== null;
    }

    public function registrar(Producto $producto): int
    {
        $this->validarReferencia($producto->referencia, null);
        $id = $this->bd->siguienteId();
        $this->bd->productos[$id] = $this->aFila($producto->conId($id)) + ['activo' => true];
        return $id;
    }

    public function actualizar(Producto $producto): void
    {
        $this->validarReferencia($producto->referencia, $producto->id);
        $this->bd->productos[$producto->id] = $this->aFila($producto) + ['activo' => true];
    }

    public function desactivar(int $id): bool
    {
        if (!($this->bd->productos[$id]['activo'] ?? false)) {
            return false;
        }
        $this->bd->productos[$id]['activo'] = false;
        return true;
    }

    public function contarActivos(): int
    {
        return count($this->listarActivos());
    }

    private function validarReferencia(string $referencia, ?int $excepto): void
    {
        foreach ($this->bd->productos as $id => $p) {
            if ($p['referencia'] === $referencia && $id !== $excepto) {
                throw new ReferenciaDuplicadaException();
            }
        }
    }

    private function aFila(Producto $p): array
    {
        return ['producto' => $p, 'referencia' => $p->referencia, 'id' => $p->id];
    }

    private function aProducto(array $fila): Producto
    {
        /** @var Producto $p */
        $p = $fila['producto'];
        $existencias = 0;
        foreach ($this->bd->inventario as $i) {
            if ($i['producto_id'] === $p->id) {
                $existencias += $i['cantidad'];
            }
        }
        $imagen = null;
        foreach ($this->bd->imagenes as $img) {
            if ($img['producto_id'] === $p->id) {
                $imagen = $img['ruta'];
                break;
            }
        }
        $categoria = $this->bd->categorias[$p->categoriaId]['nombre'] ?? null;

        return new Producto($p->id, $p->nombre, $p->referencia, $p->categoriaId, $p->genero, $p->descripcion,
            $p->precioCompra, $p->precioVenta, $categoria, $existencias, $imagen);
    }
}

final class ImagenesEnMemoria implements ImagenProductoRepository
{
    public function __construct(private readonly MemoriaBD $bd) {}

    public function listarPorProducto(int $productoId): array
    {
        $lista = array_filter($this->bd->imagenes, fn ($i) => $i['producto_id'] === $productoId);
        usort($lista, fn ($a, $b) => [$a['orden'], $a['id']] <=> [$b['orden'], $b['id']]);
        return array_map(fn ($i) => new ImagenProducto($i['id'], $i['producto_id'], $i['nombre'], $i['ruta'], $i['orden']), $lista);
    }

    public function listarPorProductos(array $productosIds): array
    {
        $resultado = [];
        foreach ($productosIds as $id) {
            $resultado[$id] = $this->listarPorProducto($id);
        }
        return $resultado;
    }

    public function agregar(int $productoId, string $nombreArchivo, string $ruta, int $orden): void
    {
        $id = $this->bd->siguienteId();
        $this->bd->imagenes[$id] = ['id' => $id, 'producto_id' => $productoId, 'nombre' => $nombreArchivo, 'ruta' => $ruta, 'orden' => $orden];
    }

    public function eliminar(int $imagenId, int $productoId): void
    {
        if (($this->bd->imagenes[$imagenId]['producto_id'] ?? null) === $productoId) {
            unset($this->bd->imagenes[$imagenId]);
        }
    }

    public function reordenar(int $productoId): void
    {
        $orden = 1;
        foreach ($this->listarPorProducto($productoId) as $imagen) {
            $this->bd->imagenes[$imagen->id]['orden'] = $orden++;
        }
    }
}

final class InventarioEnMemoria implements InventarioRepository
{
    public function __construct(private readonly MemoriaBD $bd) {}

    public function tallasDeProducto(int $productoId, bool $soloDisponibles = false): array
    {
        $tallas = [];
        foreach ($this->bd->inventario as $id => $i) {
            if ($i['producto_id'] === $productoId && (!$soloDisponibles || $i['cantidad'] > 0)) {
                $tallas[] = new TallaInventario($i['talla'], $i['cantidad'], $id);
            }
        }
        usort($tallas, fn ($a, $b) => strcmp($a->talla, $b->talla));
        return $tallas;
    }

    public function reiniciarExistencias(int $productoId): void
    {
        foreach ($this->bd->inventario as $id => $i) {
            if ($i['producto_id'] === $productoId) {
                $this->bd->inventario[$id]['cantidad'] = 0;
            }
        }
    }

    public function guardarTalla(int $productoId, TallaInventario $talla): void
    {
        foreach ($this->bd->inventario as $id => $i) {
            if ($i['producto_id'] === $productoId && $i['talla'] === $talla->talla) {
                $this->bd->inventario[$id]['cantidad'] = $talla->cantidadDisponible;
                return;
            }
        }
        $id = $this->bd->siguienteId();
        $this->bd->inventario[$id] = ['producto_id' => $productoId, 'talla' => $talla->talla, 'cantidad' => $talla->cantidadDisponible];
    }

    public function buscarItem(int $inventarioId): ?ItemInventario
    {
        $i = $this->bd->inventario[$inventarioId] ?? null;
        if ($i === null || !($this->bd->productos[$i['producto_id']]['activo'] ?? false)) {
            return null;
        }
        /** @var Producto $p */
        $p = $this->bd->productos[$i['producto_id']]['producto'];
        return new ItemInventario($inventarioId, $p->id, $p->nombre, $p->referencia, $i['talla'], $i['cantidad'], $p->precioVenta);
    }

    public function buscarItemPorTalla(int $productoId, string $talla): ?ItemInventario
    {
        foreach ($this->bd->inventario as $id => $i) {
            if ($i['producto_id'] === $productoId && $i['talla'] === $talla) {
                return $this->buscarItem($id);
            }
        }
        return null;
    }

    public function buscarItemDeProducto(int $inventarioId, int $productoId): ?ItemInventario
    {
        $item = $this->buscarItem($inventarioId);
        return $item !== null && $item->productoId === $productoId ? $item : null;
    }

    public function bloquearItem(int $inventarioId): ?ItemInventario
    {
        return $this->buscarItem($inventarioId);
    }

    public function descontar(int $inventarioId, int $cantidad): bool
    {
        if (($this->bd->inventario[$inventarioId]['cantidad'] ?? -1) < $cantidad) {
            return false;
        }
        $this->bd->inventario[$inventarioId]['cantidad'] -= $cantidad;
        return true;
    }

    public function devolverExistenciasDePedido(int $pedidoId): void
    {
        foreach ($this->bd->detallePedidos as $d) {
            if ($d['pedido_id'] === $pedidoId) {
                $this->bd->inventario[$d['linea']->inventarioId]['cantidad'] += $d['linea']->cantidad;
            }
        }
    }

    public function listarItemsConExistencias(): array
    {
        $items = [];
        foreach (array_keys($this->bd->inventario) as $id) {
            $item = $this->buscarItem($id);
            if ($item !== null && $item->estaDisponible()) {
                $items[] = $item;
            }
        }
        return $items;
    }
}

final class ClientesEnMemoria implements ClienteRepository
{
    public function __construct(private readonly MemoriaBD $bd) {}

    public function listar(): array { return array_values(array_reverse($this->bd->clientes, true)); }

    public function listarPorNombre(): array
    {
        $lista = array_values($this->bd->clientes);
        usort($lista, fn ($a, $b) => strcmp($a->nombre, $b->nombre));
        return $lista;
    }

    public function buscarPorId(int $id): ?Cliente { return $this->bd->clientes[$id] ?? null; }

    public function buscarPorCorreo(string $correo): ?Cliente
    {
        foreach ($this->bd->clientes as $c) {
            if ($c->correo === $correo) {
                return $c;
            }
        }
        return null;
    }

    public function registrar(Cliente $c): int
    {
        $id = $this->bd->siguienteId();
        $this->bd->clientes[$id] = new Cliente($id, $c->nombre, $c->telefono, $c->direccion, $c->correo, $c->passwordHash, '2026-12-13 10:00:00');
        return $id;
    }

    public function actualizar(Cliente $c): void
    {
        $actual = $this->bd->clientes[$c->id];
        $this->bd->clientes[$c->id] = new Cliente($c->id, $c->nombre, $c->telefono, $c->direccion, $actual->correo, $actual->passwordHash, $actual->fechaRegistro);
    }

    public function eliminar(int $id): bool
    {
        foreach ($this->bd->pedidos as $p) {
            if ($p['cliente_id'] === $id) {
                throw new ClienteConPedidosException();
            }
        }
        $existia = isset($this->bd->clientes[$id]);
        unset($this->bd->clientes[$id]);
        return $existia;
    }

    public function contar(): int { return count($this->bd->clientes); }
}

final class PedidosEnMemoria implements PedidoRepository
{
    public function __construct(private readonly MemoriaBD $bd) {}

    public function registrar(Pedido $pedido): int
    {
        $id = $this->bd->siguienteId();
        $this->bd->pedidos[$id] = [
            'cliente_id' => $pedido->clienteId, 'estado' => $pedido->estado, 'total' => $pedido->total,
            'direccion' => $pedido->entrega?->direccion, 'ciudad' => $pedido->entrega?->ciudad->nombre,
            'metodo' => $pedido->entrega?->metodoPago->value,
        ];
        foreach ($pedido->lineas as $linea) {
            $this->bd->detallePedidos[] = ['pedido_id' => $id, 'linea' => $linea];
        }
        return $id;
    }

    public function bloquear(int $pedidoId): ?Pedido { return $this->buscar($pedidoId); }

    public function contarLineas(int $pedidoId): int { return count($this->lineas($pedidoId)); }

    public function actualizarEstado(int $pedidoId, EstadoPedido $estado): void
    {
        $this->bd->pedidos[$pedidoId]['estado'] = $estado;
    }

    public function listar(): array
    {
        return array_values(array_map(fn ($id) => $this->buscar($id), array_reverse(array_keys($this->bd->pedidos))));
    }

    public function buscarDeCliente(int $pedidoId, int $clienteId): ?Pedido
    {
        $pedido = $this->buscar($pedidoId);
        return $pedido !== null && $pedido->clienteId === $clienteId ? $pedido : null;
    }

    public function contarPorEstado(EstadoPedido $estado): int
    {
        return count(array_filter($this->bd->pedidos, fn ($p) => $p['estado'] === $estado));
    }

    /** @return LineaPedido[] */
    public function lineas(int $pedidoId): array
    {
        $lineas = [];
        foreach ($this->bd->detallePedidos as $d) {
            if ($d['pedido_id'] === $pedidoId) {
                $lineas[] = $d['linea'];
            }
        }
        return $lineas;
    }

    private function buscar(int $id): ?Pedido
    {
        $p = $this->bd->pedidos[$id] ?? null;
        if ($p === null) {
            return null;
        }
        $cliente = $this->bd->clientes[$p['cliente_id']] ?? null;
        $lineas = $this->lineas($id);
        return new Pedido($id, $p['cliente_id'], $p['estado'], $p['total'], $lineas, null, '2026-12-13 10:00:00',
            $cliente?->nombre, $cliente?->telefono, $p['direccion'], $p['ciudad'], $p['metodo'], count($lineas));
    }
}

final class VentasEnMemoria implements VentaRepository
{
    public function __construct(private readonly MemoriaBD $bd) {}

    public function registrarDesdePedido(Pedido $pedido): int
    {
        foreach ($this->bd->ventas as $v) {
            if ($v['pedido_id'] === $pedido->id) {
                throw new \RuntimeException('Duplicate entry (pedido_id UNIQUE)', 1062);
            }
        }
        $id = $this->bd->siguienteId();
        $this->bd->ventas[$id] = ['pedido_id' => $pedido->id, 'cliente_id' => $pedido->clienteId, 'total' => $pedido->total];
        return $id;
    }

    public function copiarDetallesDePedido(int $ventaId, int $pedidoId): int
    {
        $copiadas = 0;
        foreach ($this->bd->detallePedidos as $d) {
            if ($d['pedido_id'] === $pedidoId) {
                $this->bd->detalleVentas[] = ['venta_id' => $ventaId, 'linea' => $d['linea']];
                $copiadas++;
            }
        }
        return $copiadas;
    }

    public function listar(): array
    {
        $ventas = [];
        foreach (array_reverse($this->bd->ventas, true) as $id => $v) {
            $cliente = $this->bd->clientes[$v['cliente_id']];
            $detalles = array_values(array_map(fn ($d) => $d['linea'],
                array_filter($this->bd->detalleVentas, fn ($d) => $d['venta_id'] === $id)));
            $ventas[] = new Venta($id, $v['pedido_id'], $v['cliente_id'], $cliente->nombre, $cliente->telefono,
                '2026-12-13 10:00:00', $v['total'], $detalles);
        }
        return $ventas;
    }

    public function contar(): int { return count($this->bd->ventas); }

    public function totalAcumulado(): float { return (float) array_sum(array_column($this->bd->ventas, 'total')); }
}

final class CarritoEnMemoria implements AlmacenCarrito
{
    private array $items = [];

    public function obtener(): array { return $this->items; }

    public function guardar(array $items): void { $this->items = $items; }
}

final class AlmacenImagenesEnMemoria implements AlmacenImagenes
{
    /** @var string[] rutas guardadas actualmente */
    public array $archivos = [];

    public function prepararDirectorio(): void {}

    public function guardar(ArchivoSubido $archivo): ImagenAlmacenada
    {
        $nombre = bin2hex(random_bytes(4)) . '.' . $archivo->extension();
        $this->archivos[] = '../uploads/productos/' . $nombre;
        return new ImagenAlmacenada($nombre, '../uploads/productos/' . $nombre);
    }

    public function eliminar(string $ruta): void
    {
        $this->archivos = array_values(array_diff($this->archivos, [$ruta]));
    }
}

final class CifradorFalso implements CifradorContrasenas
{
    public function cifrar(string $contrasena): string { return 'hash:' . $contrasena; }

    public function verificar(string $contrasena, string $hash): bool { return $hash === 'hash:' . $contrasena; }
}
