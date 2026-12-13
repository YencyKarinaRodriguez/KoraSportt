<?php

declare(strict_types=1);

use KoraSport\Application\Dto\ArchivoSubido;
use KoraSport\Application\Producto\GuardarProductoComando;
use KoraSport\Tests\Escenario;

Prueba::grupo('HU01 / HU02: productos e inventario por talla');

/** Comando de ejemplo; se pueden sobrescribir campos con $cambios. */
function comandoProducto(array $cambios = []): GuardarProductoComando
{
    $datos = $cambios + [
        'esActualizacion' => false,
        'productoId' => 0,
        'nombre' => 'Tenis Running',
        'referencia' => 'KS-RUN-01',
        'categoriaId' => 1,
        'genero' => 'dama',
        'descripcion' => 'Livianos',
        'precioCompra' => '90.000',
        'precioVenta' => '150.000',
        'tallas' => [['talla' => '37', 'cantidad' => '4'], ['talla' => '38', 'cantidad' => '2']],
        'imagenesEliminar' => [],
        'archivos' => [new ArchivoSubido('/tmp/x', 1000, 'image/jpeg', true)],
    ];

    return new GuardarProductoComando(...$datos);
}

Prueba::caso('Registrar producto con fotos, precios y tallas (HU01-1,2,3 / HU02-1)', function (): void {
    $e = new Escenario();
    $id = $e->guardarProducto()->ejecutar(comandoProducto());

    $detalle = $e->consultarProductos()->detalle($id);
    iguales('Tenis Running', $detalle->producto->nombre);
    iguales(150000.0, $detalle->producto->precioVenta);
    iguales(1, count($detalle->imagenes));
    iguales(6, $detalle->totalExistencias());
});

Prueba::caso('Campos obligatorios', function (): void {
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto(['nombre' => ' '])),
        'Completa correctamente todos los campos obligatorios.'
    );
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto(['precioVenta' => 'abc'])),
        'Completa correctamente todos los campos obligatorios.'
    );
});

Prueba::caso('No se permite la misma talla dos veces', function (): void {
    $tallas = [['talla' => '38', 'cantidad' => '1'], ['talla' => '38', 'cantidad' => '2']];
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto(['tallas' => $tallas])),
        'No puedes registrar la misma talla dos veces.'
    );
});

Prueba::caso('Al menos una talla', function (): void {
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto(['tallas' => []])),
        'Debes registrar al menos una talla y su cantidad.'
    );
});

Prueba::caso('Fotografías: mínimo 1, máximo 5, tipo y tamaño', function (): void {
    $foto = new ArchivoSubido('/tmp/x', 1000, 'image/png', true);
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto(['archivos' => []])),
        'Cada producto debe tener al menos una fotografía.'
    );
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto(['archivos' => array_fill(0, 6, $foto)])),
        'Cada producto puede tener máximo 5 fotografías. Quita algunas o selecciona menos.'
    );
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto([
            'archivos' => [new ArchivoSubido('/tmp/x', 1000, 'application/pdf', true)],
        ])),
        'Solo se permiten imágenes JPG, PNG o WEBP.'
    );
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto([
            'archivos' => [new ArchivoSubido('/tmp/x', 7 * 1024 * 1024, 'image/png', true)],
        ])),
        'Máximo 6 MB por fotografía.'
    );
});

Prueba::caso('Referencia duplicada', function (): void {
    falla(
        fn () => (new Escenario())->guardarProducto()->ejecutar(comandoProducto(['referencia' => 'KS-001'])),
        'La referencia ya está registrada. Verifica los datos.'
    );
});

Prueba::caso('Si falla, no quedan fotos huérfanas ni datos a medias', function (): void {
    $e = new Escenario();
    $productosAntes = count($e->bd->productos);

    try {
        $e->guardarProducto()->ejecutar(comandoProducto(['referencia' => 'KS-001']));
    } catch (\Throwable) {
    }

    iguales($productosAntes, count($e->bd->productos));
    iguales([], $e->almacenImagenes->archivos);
});

Prueba::caso('Modificar producto: tallas no enviadas quedan en 0 (HU01-4 / HU02)', function (): void {
    $e = new Escenario();
    $e->guardarProducto()->ejecutar(comandoProducto([
        'esActualizacion' => true,
        'productoId' => $e->productoId,
        'referencia' => 'KS-001',
        'precioVenta' => '120.000',
        'tallas' => [['talla' => '40', 'cantidad' => '9']],
        'archivos' => [],
    ]));

    $detalle = $e->consultarProductos()->detalle($e->productoId);
    iguales(120000.0, $detalle->producto->precioVenta);
    iguales(9, $e->existencias($e->talla40));
    iguales(0, $e->existencias($e->talla41));
});

Prueba::caso('No se puede quitar la única fotografía', function (): void {
    $e = new Escenario();
    $idImagen = array_key_first($e->bd->imagenes);
    falla(
        fn () => $e->guardarProducto()->ejecutar(comandoProducto([
            'esActualizacion' => true,
            'productoId' => $e->productoId,
            'referencia' => 'KS-001',
            'imagenesEliminar' => [$idImagen],
            'archivos' => [],
        ])),
        'Cada producto debe tener al menos una fotografía.'
    );
});

Prueba::caso('Eliminar (desactivar) producto lo oculta del listado', function (): void {
    $e = new Escenario();
    $e->desactivarProducto()->ejecutar($e->productoId);
    iguales(0, count($e->consultarProductos()->listarActivos()));
    falla(fn () => $e->desactivarProducto()->ejecutar($e->productoId), 'No fue posible eliminar el producto.');
});
