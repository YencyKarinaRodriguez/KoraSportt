<?php

declare(strict_types=1);

use KoraSport\Application\Tienda\MensajeWhatsApp;
use KoraSport\Tests\Escenario;

Prueba::grupo('HU07 / HU08 / HU09 / HU10: tienda virtual');

Prueba::caso('Catálogo muestra productos activos con fotos y existencias (HU07)', function (): void {
    $catalogo = (new Escenario())->consultarProductos()->catalogo();
    iguales(1, count($catalogo));
    iguales(1, count($catalogo[0]->imagenes));
    iguales(6, $catalogo[0]->producto->existencias);
    iguales('Tenis deportivos', $catalogo[0]->producto->categoria);
});

Prueba::caso('Agregar al carrito y calcular el total (HU08-1,2,5)', function (): void {
    $e = new Escenario();
    $carrito = $e->carrito();
    $carrito->agregar($e->productoId, '40', 2);
    $carrito->agregar($e->productoId, '40', 1);

    $contenido = $carrito->contenido();
    iguales(1, count($contenido->lineas));
    iguales(3, $contenido->lineas[0]->cantidad);
    iguales(300000.0, $contenido->total());
    iguales(3, $carrito->cantidadDeArticulos());
});

Prueba::caso('El carrito valida existencias (HU08-4)', function (): void {
    $e = new Escenario();
    falla(fn () => $e->carrito()->agregar($e->productoId, '41', 2), 'No hay suficientes unidades disponibles. Existencias: 1');
    falla(fn () => $e->carrito()->agregar($e->productoId, '45', 1), 'No encontramos esa talla para el producto seleccionado.');
    falla(fn () => $e->carrito()->agregar($e->productoId, '40', 0), 'Selecciona una talla y una cantidad válida.');
});

Prueba::caso('Modificar talla/cantidad y eliminar del carrito (HU08-3)', function (): void {
    $e = new Escenario();
    $carrito = $e->carrito();
    $carrito->agregar($e->productoId, '40', 1);
    $carrito->editar($e->talla40, $e->productoId, $e->talla41, 1);
    iguales([$e->talla41 => 1], $e->almacenCarrito->obtener());

    $carrito->eliminar($e->talla41);
    afirmar($carrito->estaVacio());
    falla(fn () => $carrito->eliminar($e->talla41), 'No se encontró el producto en el carrito.');
});

Prueba::caso('El carrito se ajusta si bajan las existencias', function (): void {
    $e = new Escenario();
    $e->carrito()->agregar($e->productoId, '40', 4);
    $e->bd->inventario[$e->talla40]['cantidad'] = 2;

    iguales(2, $e->carrito()->contenido()->lineas[0]->cantidad);
});

Prueba::caso('Finalizar compra registra el pedido, descuenta y vacía el carrito (HU09-6,7)', function (): void {
    $e = new Escenario();
    $e->carrito()->agregar($e->productoId, '40', 2);

    $pedidoId = $e->finalizarCompra()->ejecutar($e->clienteId, 'Calle 10', 'Ibagué, Tolima', 'Contraentrega');

    $pedido = $e->pedidos->buscarDeCliente($pedidoId, $e->clienteId);
    iguales('Contraentrega', $pedido->metodoPago);
    iguales('Ibagué, Tolima', $pedido->ciudadEntrega);
    iguales(3, $e->existencias($e->talla40));
    afirmar($e->carrito()->estaVacio());
});

Prueba::caso('Si no hay existencias al confirmar, el carrito se conserva (HU09-6)', function (): void {
    $e = new Escenario();
    $e->carrito()->agregar($e->productoId, '41', 1);
    $e->bd->inventario[$e->talla41]['cantidad'] = 0;

    falla(
        fn () => $e->finalizarCompra()->ejecutar($e->clienteId, 'Calle 10', 'Bogotá', 'Nequi'),
        'No hay suficientes unidades de Tenis Air Max talla 41. Disponibles: 0'
    );
    afirmar(!$e->carrito()->estaVacio());
});

Prueba::caso('Mensaje de WhatsApp con número de pedido, productos y total (HU10-2,3)', function (): void {
    $e = new Escenario();
    $e->carrito()->agregar($e->productoId, '40', 2);
    $id = $e->finalizarCompra()->ejecutar($e->clienteId, 'Calle 10', 'Bogotá', 'Nequi');
    $pedido = $e->pedidos->buscarDeCliente($id, $e->clienteId);

    $whatsapp = new MensajeWhatsApp('573232701932');
    $texto = $whatsapp->texto($pedido);

    afirmar(str_contains($texto, "PEDIDO #{$id}"), 'Falta el número de pedido');
    afirmar(str_contains($texto, 'Tenis Air Max | Talla: 40 | Cantidad: 2'), 'Faltan los productos');
    afirmar(str_contains($texto, 'TOTAL: $200.000'), 'Falta el total');
    afirmar(str_starts_with($whatsapp->enlace($pedido), 'https://wa.me/573232701932?text='));
});
