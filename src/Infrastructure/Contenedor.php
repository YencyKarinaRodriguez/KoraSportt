<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure;

use KoraSport\Application\Cliente\GestionarClientes;
use KoraSport\Application\Cliente\IniciarSesionCliente;
use KoraSport\Application\Cliente\RegistrarCuentaCliente;
use KoraSport\Application\Panel\ObtenerResumenPanel;
use KoraSport\Application\Pedido\CambiarEstadoPedido;
use KoraSport\Application\Pedido\ConsultarPedidos;
use KoraSport\Application\Pedido\RegistrarPedido;
use KoraSport\Application\Port\AlmacenImagenes;
use KoraSport\Application\Port\CifradorContrasenas;
use KoraSport\Application\Port\Transaccion;
use KoraSport\Domain\Repository\CategoriaRepository;
use KoraSport\Domain\Repository\ClienteRepository;
use KoraSport\Domain\Repository\ImagenProductoRepository;
use KoraSport\Domain\Repository\InventarioRepository;
use KoraSport\Domain\Repository\PedidoRepository;
use KoraSport\Domain\Repository\ProductoRepository;
use KoraSport\Domain\Repository\VentaRepository;
use KoraSport\Application\Producto\ConsultarProductos;
use KoraSport\Application\Producto\DesactivarProducto;
use KoraSport\Application\Producto\GuardarProducto;
use KoraSport\Application\Tienda\Carrito;
use KoraSport\Application\Tienda\FinalizarCompra;
use KoraSport\Application\Tienda\MensajeWhatsApp;
use KoraSport\Application\Venta\ConsultarVentas;
use KoraSport\Infrastructure\Http\Controller\Admin\ClienteController;
use KoraSport\Infrastructure\Http\Controller\Admin\PanelController;
use KoraSport\Infrastructure\Http\Controller\Admin\PedidoController;
use KoraSport\Infrastructure\Http\Controller\Admin\ProductoController;
use KoraSport\Infrastructure\Http\Controller\Admin\VentaController;
use KoraSport\Infrastructure\Http\Controller\Tienda\CarritoController;
use KoraSport\Infrastructure\Http\Controller\Tienda\CatalogoController;
use KoraSport\Infrastructure\Http\Controller\Tienda\CompraController;
use KoraSport\Infrastructure\Http\Controller\Tienda\CuentaController;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;
use KoraSport\Infrastructure\Persistence\MySql\BaseDeDatos;
use KoraSport\Infrastructure\Persistence\MySql\MySqlCategoriaRepository;
use KoraSport\Infrastructure\Persistence\MySql\MySqlClienteRepository;
use KoraSport\Infrastructure\Persistence\MySql\MySqlImagenProductoRepository;
use KoraSport\Infrastructure\Persistence\MySql\MySqlInventarioRepository;
use KoraSport\Infrastructure\Persistence\MySql\MySqlPedidoRepository;
use KoraSport\Infrastructure\Persistence\MySql\MySqlProductoRepository;
use KoraSport\Infrastructure\Persistence\MySql\MySqlVentaRepository;
use KoraSport\Infrastructure\Persistence\MySql\TransaccionMySql;
use KoraSport\Infrastructure\Security\CifradorContrasenasNativo;
use KoraSport\Infrastructure\Session\SesionTienda;
use KoraSport\Infrastructure\Storage\AlmacenImagenesLocal;

/**
 * Contenedor de dependencias (composition root).
 *
 * Es el ÚNICO lugar donde se decide qué implementación concreta (adaptador)
 * se conecta a cada interfaz (puerto). Si mañana se cambia MySQL por otra
 * base de datos, solo se modifican los métodos de la sección "Adaptadores".
 * Las pruebas de punta a punta heredan de esta clase y reemplazan esos
 * métodos por adaptadores en memoria (tests/e2e/ContenedorEnMemoria.php).
 */
class Contenedor
{
    /** @var array<string, object> instancias ya creadas (una por servicio) */
    private array $instancias = [];

    /** @param array<string, mixed> $config contenido de config/config.php */
    public function __construct(protected readonly array $config)
    {
    }

    // ===================== Controladores (entrada HTTP) =====================

    public function panel(): PanelController
    {
        return new PanelController($this->peticion(), $this->vista(), new ObtenerResumenPanel(
            $this->productos(),
            $this->clientes(),
            $this->pedidos(),
            $this->ventas()
        ));
    }

    public function productosAdmin(): ProductoController
    {
        $img = $this->config['imagenes'];

        return new ProductoController(
            $this->peticion(),
            $this->vista(),
            $this->consultarProductos(),
            new GuardarProducto(
                $this->productos(),
                $this->categorias(),
                $this->inventario(),
                $this->imagenes(),
                $this->almacenImagenes(),
                $this->transaccion(),
                $img['tamano_maximo_bytes'],
                $img['minimo_por_producto'],
                $img['maximo_por_producto']
            ),
            new DesactivarProducto($this->productos()),
            $img['tamano_maximo_bytes'],
            $img['maximo_por_producto']
        );
    }

    public function clientesAdmin(): ClienteController
    {
        return new ClienteController($this->peticion(), $this->vista(), new GestionarClientes($this->clientes()));
    }

    public function pedidosAdmin(): PedidoController
    {
        return new PedidoController(
            $this->peticion(),
            $this->vista(),
            $this->consultarPedidos(),
            $this->registrarPedido(),
            new CambiarEstadoPedido($this->pedidos(), $this->inventario(), $this->ventas(), $this->transaccion())
        );
    }

    public function ventasAdmin(): VentaController
    {
        return new VentaController($this->peticion(), $this->vista(), new ConsultarVentas($this->ventas()));
    }

    public function catalogo(): CatalogoController
    {
        return new CatalogoController(
            $this->peticion(),
            $this->vista(),
            $this->sesion(),
            $this->carrito(),
            $this->consultarProductos()
        );
    }

    public function carritoTienda(): CarritoController
    {
        return new CarritoController($this->peticion(), $this->vista(), $this->sesion(), $this->carrito());
    }

    public function compra(): CompraController
    {
        return new CompraController(
            $this->peticion(),
            $this->vista(),
            $this->sesion(),
            $this->carrito(),
            $this->clientes(),
            new FinalizarCompra($this->carrito(), $this->registrarPedido()),
            $this->consultarPedidos(),
            new MensajeWhatsApp($this->config['tienda']['whatsapp'])
        );
    }

    public function cuenta(): CuentaController
    {
        $cifrador = $this->cifrador();

        return new CuentaController(
            $this->peticion(),
            $this->vista(),
            $this->sesion(),
            $this->carrito(),
            new RegistrarCuentaCliente($this->clientes(), $cifrador),
            new IniciarSesionCliente($this->clientes(), $cifrador)
        );
    }

    // ===================== Servicios compartidos =====================

    public function bd(): BaseDeDatos
    {
        return $this->unico(BaseDeDatos::class, fn () => new BaseDeDatos($this->config['db']));
    }

    private function peticion(): Peticion
    {
        return $this->unico(Peticion::class, static fn () => new Peticion());
    }

    private function vista(): Vista
    {
        return $this->unico(Vista::class, static fn () => new Vista(dirname(__DIR__, 2) . '/views'));
    }

    protected function sesion(): SesionTienda
    {
        return $this->unico(SesionTienda::class, static fn () => new SesionTienda());
    }

    private function carrito(): Carrito
    {
        return $this->unico(Carrito::class, fn () => new Carrito($this->sesion(), $this->inventario()));
    }

    protected function transaccion(): Transaccion
    {
        return $this->unico(TransaccionMySql::class, fn () => new TransaccionMySql($this->bd()));
    }

    private function registrarPedido(): RegistrarPedido
    {
        return new RegistrarPedido($this->pedidos(), $this->inventario(), $this->clientes(), $this->transaccion());
    }

    private function consultarProductos(): ConsultarProductos
    {
        return new ConsultarProductos(
            $this->productos(),
            $this->categorias(),
            $this->inventario(),
            $this->imagenes()
        );
    }

    private function consultarPedidos(): ConsultarPedidos
    {
        return new ConsultarPedidos($this->pedidos(), $this->clientes(), $this->inventario());
    }

    // ===================== Adaptadores de salida (MySQL, disco) =====================

    protected function cifrador(): CifradorContrasenas
    {
        return new CifradorContrasenasNativo();
    }

    protected function categorias(): CategoriaRepository
    {
        return $this->unico(MySqlCategoriaRepository::class, fn () => new MySqlCategoriaRepository($this->bd()));
    }

    protected function almacenImagenes(): AlmacenImagenes
    {
        $img = $this->config['imagenes'];

        return $this->unico(
            AlmacenImagenesLocal::class,
            static fn () => new AlmacenImagenesLocal($img['directorio'], $img['ruta_publica'])
        );
    }

    protected function productos(): ProductoRepository
    {
        return $this->unico(MySqlProductoRepository::class, fn () => new MySqlProductoRepository($this->bd()));
    }

    protected function imagenes(): ImagenProductoRepository
    {
        return $this->unico(
            MySqlImagenProductoRepository::class,
            fn () => new MySqlImagenProductoRepository($this->bd())
        );
    }

    protected function inventario(): InventarioRepository
    {
        return $this->unico(MySqlInventarioRepository::class, fn () => new MySqlInventarioRepository($this->bd()));
    }

    protected function clientes(): ClienteRepository
    {
        return $this->unico(MySqlClienteRepository::class, fn () => new MySqlClienteRepository($this->bd()));
    }

    protected function pedidos(): PedidoRepository
    {
        return $this->unico(MySqlPedidoRepository::class, fn () => new MySqlPedidoRepository($this->bd()));
    }

    protected function ventas(): VentaRepository
    {
        return $this->unico(MySqlVentaRepository::class, fn () => new MySqlVentaRepository($this->bd()));
    }

    /**
     * @template T of object
     * @param class-string<T> $clave
     * @param callable(): T   $fabrica
     * @return T
     */
    protected function unico(string $clave, callable $fabrica): object
    {
        return $this->instancias[$clave] ??= $fabrica();
    }
}
