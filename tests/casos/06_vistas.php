<?php

declare(strict_types=1);

use KoraSport\Application\Panel\ResumenPanel;
use KoraSport\Application\Pedido\LineaSolicitada;
use KoraSport\Application\Tienda\MensajeWhatsApp;
use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Domain\Model\MetodoPago;
use KoraSport\Infrastructure\Http\Mensaje;
use KoraSport\Infrastructure\Http\View\Vista;
use KoraSport\Tests\Escenario;

Prueba::grupo('Vistas: todas las páginas se generan sin errores');

/** Genera la vista y verifica que contenga los textos indicados. */
function vistaContiene(string $plantilla, array $datos, array $textos): string
{
    $html = (new Vista(__DIR__ . '/../../views'))->renderizar($plantilla, $datos);

    foreach ($textos as $texto) {
        afirmar(str_contains($html, $texto), "La vista {$plantilla} no contiene: {$texto}");
    }

    afirmar(!str_contains($html, 'Warning:') && !str_contains($html, 'Notice:'), "Advertencia de PHP en {$plantilla}");

    return $html;
}

/** Escenario con un pedido entregado, uno pendiente y una venta. */
function escenarioConMovimientos(): Escenario
{
    $e = new Escenario();
    $entregado = $e->registrarPedido()->ejecutar($e->clienteId, [new LineaSolicitada($e->talla40, 1)]);
    $e->cambiarEstado()->ejecutar($entregado, 'entregado');
    $e->carrito()->agregar($e->productoId, '40', 1);
    $e->finalizarCompra()->ejecutar($e->clienteId, 'Calle 10 <b>', 'Ibagué', 'Contraentrega');
    $e->carrito()->agregar($e->productoId, '40', 2);

    return $e;
}

$tienda = ['clienteNombre' => 'Cliente Demo', 'cantidadCarrito' => 2];

Prueba::caso('Panel: inicio', function (): void {
    vistaContiene('admin/inicio', ['seccion' => 'inicio', 'resumen' => new ResumenPanel(5, 2, 1, 189900)],
        ['Productos activos', '$189.900', 'nav-link active']);
});

Prueba::caso('Panel: productos (registro y edición)', function (): void {
    $e = new Escenario();
    $base = [
        'seccion' => 'productos', 'mensaje' => Mensaje::exito('¡Producto registrado correctamente!'),
        'formulario' => [], 'categorias' => $e->consultarProductos()->categorias(),
        'productos' => $e->consultarProductos()->listarActivos(), 'tamanoMaximoMb' => 6, 'maximoImagenes' => 5,
    ];
    vistaContiene('admin/productos/index', $base + [
        'modoEdicion' => false, 'productoId' => 0, 'edicion' => null,
        'filasTallas' => [['talla' => '', 'cantidad' => '']],
    ], ['Registrar nuevo producto', 'KS-001', '$100.000', 'Máximo 6 MB']);

    vistaContiene('admin/productos/index', $base + [
        'modoEdicion' => true, 'productoId' => $e->productoId,
        'edicion' => $e->consultarProductos()->detalle($e->productoId),
        'filasTallas' => [['talla' => '40', 'cantidad' => '5']],
    ], ['Editar producto', 'value="actualizar"', 'imagenes_eliminar[]', 'value="80.000"']);
});

Prueba::caso('Panel: precio escrito "120.000" se conserva tras un error', function (): void {
    $e = new Escenario();
    vistaContiene('admin/productos/index', [
        'seccion' => 'productos', 'mensaje' => Mensaje::error('Completa correctamente todos los campos obligatorios.'),
        'formulario' => ['precio_compra' => '120.000', 'nombre' => 'X'], 'categorias' => [], 'productos' => [],
        'tamanoMaximoMb' => 6, 'maximoImagenes' => 5, 'modoEdicion' => false, 'productoId' => 0,
        'edicion' => null, 'filasTallas' => [['talla' => '', 'cantidad' => '']],
    ], ['value="120.000"', 'Todavía no hay productos registrados.']);
});

Prueba::caso('Panel: detalle de producto', function (): void {
    $e = new Escenario();
    vistaContiene('admin/productos/ver', ['seccion' => 'productos', 'detalle' => $e->consultarProductos()->detalle($e->productoId)],
        ['Tenis Air Max', '6 unidades', 'Disponible']);
});

Prueba::caso('Panel: clientes', function (): void {
    $e = new Escenario();
    vistaContiene('admin/clientes/index', [
        'seccion' => 'clientes', 'mensaje' => null, 'clienteEdicion' => null, 'esEdicion' => false,
        'clientes' => $e->gestionarClientes()->listar(),
    ], ['Cliente Demo', 'demo@korasport.com', 'Guardar cliente']);
});

Prueba::caso('Panel: pedidos con detalle y estados', function (): void {
    $e = escenarioConMovimientos();
    $html = vistaContiene('admin/pedidos/index', [
        'seccion' => 'pedidos', 'mensaje' => null, 'clientes' => $e->clientes->listarPorNombre(),
        'productos' => $e->inventario->listarItemsConExistencias(), 'pedidos' => $e->pedidos->listar(),
        'estados' => EstadoPedido::cases(),
    ], ['Pedido finalizado', 'En preparación', 'plantilla-fila-producto', 'Talla 40', 'Contraentrega']);
    afirmar(str_contains($html, 'Calle 10 &lt;b&gt;'), 'El HTML del usuario debe escaparse (XSS)');
});

Prueba::caso('Panel: ventas', function (): void {
    $e = escenarioConMovimientos();
    vistaContiene('admin/ventas/index', [
        'seccion' => 'ventas', 'cantidadVentas' => $e->ventas->contar(),
        'totalVentas' => $e->ventas->totalAcumulado(), 'ventas' => $e->ventas->listar(),
    ], ['Historial de ventas', 'Talla: 40', '$100.000']);
});

Prueba::caso('Tienda: catálogo', function () use ($tienda): void {
    vistaContiene('tienda/catalogo', $tienda + ['catalogo' => (new Escenario())->consultarProductos()->catalogo()],
        ['Nuestros productos', 'Tenis Air Max', 'Hola, Cliente Demo', 'contador-carrito']);
});

Prueba::caso('Tienda: detalle de producto', function () use ($tienda): void {
    $e = new Escenario();
    vistaContiene('tienda/producto', $tienda + [
        'detalle' => $e->consultarProductos()->detalle($e->productoId), 'mensaje' => null,
    ], ['Agregar al carrito', 'data-stock="5"', '(1 disponibles)']);
});

Prueba::caso('Tienda: carrito lleno y vacío', function () use ($tienda): void {
    $e = escenarioConMovimientos();
    vistaContiene('tienda/carrito', $tienda + ['mensaje' => null, 'contenido' => $e->carrito()->contenido()],
        ['Continuar con la compra', '$200.000']);
    vistaContiene('tienda/carrito', $tienda + ['mensaje' => null, 'contenido' => (new Escenario())->carrito()->contenido()],
        ['Tu carrito está vacío']);
});

Prueba::caso('Tienda: finalizar compra y confirmación', function () use ($tienda): void {
    $e = escenarioConMovimientos();
    vistaContiene('tienda/finalizar_compra', $tienda + [
        'cliente' => $e->clientes->buscarPorId($e->clienteId), 'mensaje' => null, 'total' => 200000.0,
        'direccion' => 'Calle 10', 'ciudad' => '', 'metodoPago' => 'Nequi', 'metodosPago' => MetodoPago::cases(),
    ], ['Pago contraentrega (solo Ibagué)', 'value="Nequi" selected', '$200.000']);

    $pedido = $e->pedidos->listar()[0];
    vistaContiene('tienda/confirmacion', $tienda + [
        'pedido' => $pedido, 'enlaceWhatsApp' => (new MensajeWhatsApp('573232701932'))->enlace($pedido),
    ], ['¡Tu pedido fue registrado!', 'wa.me/573232701932', 'pago contraentrega']);
});

Prueba::caso('Tienda: login y registro', function () use ($tienda): void {
    vistaContiene('tienda/login', $tienda + ['mensaje' => Mensaje::error('Correo o contraseña incorrectos.'), 'correo' => 'a@b.co'],
        ['Iniciar sesión', 'Correo o contraseña incorrectos.']);
    vistaContiene('tienda/registro', $tienda + [
        'mensaje' => null, 'nombre' => '', 'telefono' => '', 'direccion' => '', 'correo' => '', 'longitudMinima' => 8,
    ], ['Crear una cuenta', 'Mínimo 8 caracteres']);
});
