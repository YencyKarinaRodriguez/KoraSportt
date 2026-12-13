<?php

declare(strict_types=1);

use KoraSport\Domain\Model\CiudadEntrega;
use KoraSport\Domain\Model\Correo;
use KoraSport\Domain\Model\DatosEntrega;
use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Model\PoliticaContrasena;
use KoraSport\Domain\Model\Precio;
use KoraSport\Domain\Model\TallaInventario;
use KoraSport\Domain\Model\Telefono;

Prueba::grupo('Dominio: objetos de valor y reglas');

Prueba::caso('Teléfono de 10 dígitos es válido (HU06-2)', function (): void {
    iguales('3001234567', Telefono::crear(' 3001234567 ')->valor);
});

Prueba::caso('Teléfono con 9 dígitos o letras se rechaza (HU06-2)', function (): void {
    falla(fn () => Telefono::crear('300123456'), 'El teléfono debe contener exactamente 10 dígitos.');
    falla(fn () => Telefono::crear('30012345ab'), 'El teléfono debe contener exactamente 10 dígitos.');
});

Prueba::caso('Correo se normaliza a minúsculas y se valida', function (): void {
    iguales('demo@korasport.com', Correo::crear('  Demo@KoraSport.com ')->valor);
    falla(fn () => Correo::crear('demo@'), 'Ingresa un correo electrónico válido.');
});

Prueba::caso('Contraseña segura (HU06-4) y confirmación (HU06-5)', function (): void {
    afirmar(PoliticaContrasena::esSegura('Demo123*'));
    afirmar(!PoliticaContrasena::esSegura('demo123*'), 'sin mayúscula');
    afirmar(!PoliticaContrasena::esSegura('Demo1234'), 'sin carácter especial');
    afirmar(!PoliticaContrasena::esSegura('De1*'), 'muy corta');
    falla(fn () => PoliticaContrasena::validar('Demo123*', 'Demo123#'), 'Las contraseñas no coinciden.');
});

Prueba::caso('Precio "120.000" se interpreta como 120000', function (): void {
    iguales(120000.0, Precio::desdeTexto('120.000'));
    iguales(null, Precio::desdeTexto('12,5'));
    iguales(null, Precio::desdeTexto(''));
    iguales('1.250.000', Precio::formatear(1250000));
});

Prueba::caso('Talla válida y talla inválida', function (): void {
    iguales('38EUR', TallaInventario::desdeFormulario(' 38EUR ', '3')->talla);
    iguales('7.5', TallaInventario::desdeFormulario('7.5', '0')->talla);
    falla(fn () => TallaInventario::desdeFormulario('38', '-1'), 'Verifica que cada talla tenga una cantidad válida.');
    falla(fn () => TallaInventario::desdeFormulario('38 EUR', '1'), 'Verifica que cada talla tenga una cantidad válida.');
});

Prueba::caso('Ibagué se reconoce con o sin tilde, mayúsculas o ", Tolima"', function (): void {
    foreach (['Ibagué', 'IBAGUE', 'ibague tolima', 'Ibagué, Tolima', ' Ibagué - Tolima '] as $ciudad) {
        afirmar(CiudadEntrega::crear($ciudad)->esIbague(), "No reconoció: {$ciudad}");
    }
    afirmar(!CiudadEntrega::crear('Bogotá')->esIbague());
});

Prueba::caso('Contraentrega solo en Ibagué (HU09-5)', function (): void {
    falla(
        fn () => DatosEntrega::crear('Calle 1', 'Bogotá', 'Contraentrega'),
        'El pago contraentrega está disponible únicamente en Ibagué, Tolima.'
    );
    iguales('Contraentrega', DatosEntrega::crear('Calle 1', 'Ibagué, Tolima', 'Contraentrega')->metodoPago->value);
    iguales('Nequi', DatosEntrega::crear('Calle 1', 'Bogotá', 'Nequi')->metodoPago->value);
});

Prueba::caso('Datos de entrega: validaciones en orden', function (): void {
    falla(fn () => DatosEntrega::crear('', 'Ibagué', 'Nequi'), 'Debes ingresar una dirección de entrega.');
    falla(fn () => DatosEntrega::crear('Calle 1', '', 'Nequi'), 'Debes ingresar la ciudad de entrega.');
    falla(fn () => DatosEntrega::crear('Calle 1', 'Ibagué', 'Efectivo'), 'Debes seleccionar un método de pago válido.');
});

Prueba::caso('Los cinco estados del pedido y sus estados finales (HU03-4)', function (): void {
    iguales(5, count(EstadoPedido::cases()));
    afirmar(EstadoPedido::ENTREGADO->esFinal() && EstadoPedido::CANCELADO->esFinal());
    afirmar(!EstadoPedido::PENDIENTE->esFinal());
});

Prueba::caso('Un pedido finalizado no puede cambiar de estado', function (): void {
    $entregado = new Pedido(1, 1, EstadoPedido::ENTREGADO, 100);
    falla(fn () => $entregado->validarCambioA(EstadoPedido::PENDIENTE), 'Este pedido ya está finalizado y no se puede modificar.');

    $pendiente = new Pedido(1, 1, EstadoPedido::PENDIENTE, 100);
    falla(fn () => $pendiente->validarCambioA(EstadoPedido::PENDIENTE), 'El pedido ya tiene ese estado.');
});
