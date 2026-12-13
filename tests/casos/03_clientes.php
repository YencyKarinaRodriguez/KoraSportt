<?php

declare(strict_types=1);

use KoraSport\Application\Cliente\RegistroClienteComando;
use KoraSport\Application\Pedido\LineaSolicitada;
use KoraSport\Tests\Escenario;

Prueba::grupo('HU06: registro e inicio de sesión de clientes');

Prueba::caso('Crear cuenta con datos válidos (HU06-1)', function (): void {
    $e = new Escenario();
    $id = $e->registrarCuenta()->ejecutar(new RegistroClienteComando(
        'Ana Pérez', '3112223344', 'Cra 3', 'ANA@correo.com', 'Segura1#', 'Segura1#'
    ));
    iguales('ana@correo.com', $e->clientes->buscarPorId($id)->correo);
});

Prueba::caso('Correo ya registrado (HU06-3)', function (): void {
    falla(
        fn () => (new Escenario())->registrarCuenta()->ejecutar(new RegistroClienteComando(
            'Otro', '3112223344', 'Cra 3', 'demo@korasport.com', 'Segura1#', 'Segura1#'
        )),
        'Este correo ya está registrado. Intenta iniciar sesión.'
    );
});

Prueba::caso('Contraseña débil (HU06-4)', function (): void {
    falla(
        fn () => (new Escenario())->registrarCuenta()->ejecutar(new RegistroClienteComando(
            'Ana', '3112223344', 'Cra 3', 'ana@correo.com', 'debil', 'debil'
        )),
        'La contraseña debe tener mínimo 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.'
    );
});

Prueba::caso('Iniciar sesión correcto e incorrecto', function (): void {
    $e = new Escenario();
    iguales('Cliente Demo', $e->iniciarSesion()->ejecutar('DEMO@korasport.com', 'Demo123*')->nombre);
    falla(fn () => $e->iniciarSesion()->ejecutar('demo@korasport.com', 'otra'), 'Correo o contraseña incorrectos.');
    falla(fn () => $e->iniciarSesion()->ejecutar('', ''), 'Ingresa tu correo y contraseña.');
});

Prueba::caso('Panel: no se elimina un cliente con pedidos', function (): void {
    $e = new Escenario();
    $e->registrarPedido()->ejecutar($e->clienteId, [new LineaSolicitada($e->talla40, 1)]);
    falla(
        fn () => $e->gestionarClientes()->eliminar($e->clienteId),
        'No se puede eliminar este cliente porque tiene pedidos asociados.'
    );
});

Prueba::caso('Panel: registrar cliente valida campos y teléfono', function (): void {
    $gestion = (new Escenario())->gestionarClientes();
    falla(fn () => $gestion->registrar('', '3001234567', 'Calle'), 'Todos los campos son obligatorios.');
    falla(fn () => $gestion->registrar('Ana', '123', 'Calle'), 'El teléfono debe contener exactamente 10 dígitos.');
});
