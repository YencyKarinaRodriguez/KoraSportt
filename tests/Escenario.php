<?php

declare(strict_types=1);

namespace KoraSport\Tests;

use KoraSport\Application\Cliente\GestionarClientes;
use KoraSport\Application\Cliente\IniciarSesionCliente;
use KoraSport\Application\Cliente\RegistrarCuentaCliente;
use KoraSport\Application\Pedido\CambiarEstadoPedido;
use KoraSport\Application\Pedido\RegistrarPedido;
use KoraSport\Application\Producto\ConsultarProductos;
use KoraSport\Application\Producto\DesactivarProducto;
use KoraSport\Application\Producto\GuardarProducto;
use KoraSport\Application\Tienda\Carrito;
use KoraSport\Application\Tienda\FinalizarCompra;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Model\Genero;
use KoraSport\Domain\Model\Producto;
use KoraSport\Tests\Dobles\AlmacenImagenesEnMemoria;
use KoraSport\Tests\Dobles\CarritoEnMemoria;
use KoraSport\Tests\Dobles\CategoriasEnMemoria;
use KoraSport\Tests\Dobles\CifradorFalso;
use KoraSport\Tests\Dobles\ClientesEnMemoria;
use KoraSport\Tests\Dobles\ImagenesEnMemoria;
use KoraSport\Tests\Dobles\InventarioEnMemoria;
use KoraSport\Tests\Dobles\MemoriaBD;
use KoraSport\Tests\Dobles\PedidosEnMemoria;
use KoraSport\Tests\Dobles\ProductosEnMemoria;
use KoraSport\Tests\Dobles\TransaccionEnMemoria;
use KoraSport\Tests\Dobles\VentasEnMemoria;

/**
 * Arma la aplicación con adaptadores en memoria y datos de ejemplo:
 *  - Producto 1 "Tenis Air Max" ($100.000): talla 40 -> 5 unidades, talla 41 -> 1 unidad.
 *  - Cliente 1 "Cliente Demo" con cuenta en la tienda.
 */
final class Escenario
{
    public MemoriaBD $bd;
    public ProductosEnMemoria $productos;
    public InventarioEnMemoria $inventario;
    public ImagenesEnMemoria $imagenes;
    public ClientesEnMemoria $clientes;
    public PedidosEnMemoria $pedidos;
    public VentasEnMemoria $ventas;
    public CarritoEnMemoria $almacenCarrito;
    public AlmacenImagenesEnMemoria $almacenImagenes;
    public TransaccionEnMemoria $transaccion;

    public int $productoId;
    public int $talla40;
    public int $talla41;
    public int $clienteId;

    public function __construct()
    {
        $this->bd = new MemoriaBD();
        $this->productos = new ProductosEnMemoria($this->bd);
        $this->inventario = new InventarioEnMemoria($this->bd);
        $this->imagenes = new ImagenesEnMemoria($this->bd);
        $this->clientes = new ClientesEnMemoria($this->bd);
        $this->pedidos = new PedidosEnMemoria($this->bd);
        $this->ventas = new VentasEnMemoria($this->bd);
        $this->almacenCarrito = new CarritoEnMemoria();
        $this->almacenImagenes = new AlmacenImagenesEnMemoria();
        $this->transaccion = new TransaccionEnMemoria($this->bd);

        $this->bd->categorias[1] = ['id' => 1, 'nombre' => 'Tenis deportivos'];

        $this->productoId = $this->productos->registrar(new Producto(
            null, 'Tenis Air Max', 'KS-001', 1, Genero::CABALLERO, 'Blancos', 80000, 100000
        ));
        $this->imagenes->agregar($this->productoId, 'a.jpg', '../uploads/productos/a.jpg', 1);
        $this->inventario->guardarTalla($this->productoId, new \KoraSport\Domain\Model\TallaInventario('40', 5));
        $this->inventario->guardarTalla($this->productoId, new \KoraSport\Domain\Model\TallaInventario('41', 1));
        [$t40, $t41] = $this->inventario->tallasDeProducto($this->productoId);
        $this->talla40 = (int) $t40->inventarioId;
        $this->talla41 = (int) $t41->inventarioId;

        $this->clienteId = $this->clientes->registrar(new Cliente(
            null, 'Cliente Demo', '3001234567', 'Calle 10', 'demo@korasport.com', 'hash:Demo123*'
        ));
    }

    public function existencias(int $inventarioId): int
    {
        return $this->bd->inventario[$inventarioId]['cantidad'];
    }

    public function registrarPedido(): RegistrarPedido
    {
        return new RegistrarPedido($this->pedidos, $this->inventario, $this->clientes, $this->transaccion);
    }

    public function cambiarEstado(): CambiarEstadoPedido
    {
        return new CambiarEstadoPedido($this->pedidos, $this->inventario, $this->ventas, $this->transaccion);
    }

    public function carrito(): Carrito
    {
        return new Carrito($this->almacenCarrito, $this->inventario);
    }

    public function finalizarCompra(): FinalizarCompra
    {
        return new FinalizarCompra($this->carrito(), $this->registrarPedido());
    }

    public function guardarProducto(): GuardarProducto
    {
        return new GuardarProducto(
            $this->productos,
            new CategoriasEnMemoria($this->bd),
            $this->inventario,
            $this->imagenes,
            $this->almacenImagenes,
            $this->transaccion,
            6 * 1024 * 1024
        );
    }

    public function consultarProductos(): ConsultarProductos
    {
        return new ConsultarProductos($this->productos, new CategoriasEnMemoria($this->bd), $this->inventario, $this->imagenes);
    }

    public function desactivarProducto(): DesactivarProducto
    {
        return new DesactivarProducto($this->productos);
    }

    public function gestionarClientes(): GestionarClientes
    {
        return new GestionarClientes($this->clientes);
    }

    public function registrarCuenta(): RegistrarCuentaCliente
    {
        return new RegistrarCuentaCliente($this->clientes, new CifradorFalso());
    }

    public function iniciarSesion(): IniciarSesionCliente
    {
        return new IniciarSesionCliente($this->clientes, new CifradorFalso());
    }
}
