<?php

declare(strict_types=1);

use KoraSport\Application\Pedido\LineaSolicitada;
use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Tests\Escenario;

Prueba::grupo('HU02 / HU03 / HU04 / HU05: pedidos, cancelación y ventas');

Prueba::caso('Registrar pedido calcula el total y descuenta existencias (HU02-3)', function (): void {
    $e = new Escenario();
    $pedidoId = $e->registrarPedido()->ejecutar($e->clienteId, [
        new LineaSolicitada($e->talla40, 2),
        new LineaSolicitada($e->talla41, 1),
    ]);

    $pedido = $e->pedidos->bloquear($pedidoId);
    iguales(300000.0, $pedido->total);
    iguales(EstadoPedido::PENDIENTE, $pedido->estado);
    iguales(3, $e->existencias($e->talla40));
    iguales(0, $e->existencias($e->talla41));
});

Prueba::caso('No se puede pedir más de lo disponible (HU02-4)', function (): void {
    $e = new Escenario();
    falla(
        fn () => $e->registrarPedido()->ejecutar($e->clienteId, [new LineaSolicitada($e->talla41, 2)]),
        'No hay suficientes unidades de Tenis Air Max talla 41. Disponibles: 1'
    );
    iguales(1, $e->existencias($e->talla41));
    iguales(0, count($e->bd->pedidos));
});

Prueba::caso('Si una línea falla, no se guarda nada (transacción)', function (): void {
    $e = new Escenario();
    try {
        $e->registrarPedido()->ejecutar($e->clienteId, [
            new LineaSolicitada($e->talla40, 1),
            new LineaSolicitada($e->talla41, 5),
        ]);
    } catch (\Throwable) {
    }
    iguales(5, $e->existencias($e->talla40));
    iguales(0, count($e->bd->pedidos));
});

Prueba::caso('Validaciones del formulario de pedido', function (): void {
    $e = new Escenario();
    falla(fn () => $e->registrarPedido()->ejecutar(0, [new LineaSolicitada($e->talla40, 1)]), 'Debes seleccionar un cliente.');
    falla(fn () => $e->registrarPedido()->ejecutar($e->clienteId, []), 'Debes agregar al menos un producto al pedido.');
    falla(fn () => $e->registrarPedido()->ejecutar(999, [new LineaSolicitada($e->talla40, 1)]), 'El cliente seleccionado no existe.');
    falla(
        fn () => $e->registrarPedido()->ejecutar($e->clienteId, [new LineaSolicitada($e->talla40, 1), new LineaSolicitada($e->talla40, 1)]),
        'No repitas el mismo producto y talla. Modifica la cantidad en una sola fila.'
    );
});

Prueba::caso('Cambiar estado a "en preparación" y "enviado" (HU03-3)', function (): void {
    $e = new Escenario();
    $id = $e->registrarPedido()->ejecutar($e->clienteId, [new LineaSolicitada($e->talla40, 1)]);
    $e->cambiarEstado()->ejecutar($id, 'en_preparacion');
    $e->cambiarEstado()->ejecutar($id, 'enviado');
    iguales(EstadoPedido::ENVIADO, $e->pedidos->bloquear($id)->estado);
});

Prueba::caso('Cancelar devuelve unidades y conserva el pedido (HU04-1..4)', function (): void {
    $e = new Escenario();
    $id = $e->registrarPedido()->ejecutar($e->clienteId, [new LineaSolicitada($e->talla40, 3)]);
    iguales(2, $e->existencias($e->talla40));

    $e->cambiarEstado()->ejecutar($id, 'cancelado');

    iguales(5, $e->existencias($e->talla40));
    iguales(EstadoPedido::CANCELADO, $e->pedidos->bloquear($id)->estado);
    iguales(0, count($e->bd->ventas));
});

Prueba::caso('Entregar registra la venta con total y productos (HU05-1..3)', function (): void {
    $e = new Escenario();
    $id = $e->registrarPedido()->ejecutar($e->clienteId, [new LineaSolicitada($e->talla40, 2)]);
    $e->cambiarEstado()->ejecutar($id, 'entregado');

    $ventas = $e->ventas->listar();
    iguales(1, count($ventas));
    iguales($id, $ventas[0]->pedidoId);
    iguales(200000.0, $ventas[0]->total);
    iguales(2, $ventas[0]->detalles[0]->cantidad);
});

Prueba::caso('No se generan ventas duplicadas para un pedido (HU05-4)', function (): void {
    $e = new Escenario();
    $id = $e->registrarPedido()->ejecutar($e->clienteId, [new LineaSolicitada($e->talla40, 1)]);
    $e->cambiarEstado()->ejecutar($id, 'entregado');

    falla(fn () => $e->cambiarEstado()->ejecutar($id, 'entregado'), 'Este pedido ya está finalizado y no se puede modificar.');
    iguales(1, count($e->bd->ventas));
});

Prueba::caso('Estado inválido o pedido inexistente', function (): void {
    $e = new Escenario();
    falla(fn () => $e->cambiarEstado()->ejecutar(1, 'perdido'), 'Los datos del pedido no son válidos.');
    falla(fn () => $e->cambiarEstado()->ejecutar(999, 'enviado'), 'El pedido no existe.');
});
