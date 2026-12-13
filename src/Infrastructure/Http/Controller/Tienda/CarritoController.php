<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Tienda;

use KoraSport\Infrastructure\Http\Mensaje;

/** Carrito de compras (HU08). */
final class CarritoController extends ControladorTienda
{
    public function index(): void
    {
        if ($this->peticion->esPost()) {
            $this->procesarAccion();
        }

        $flash = $this->sesion->tomarMensaje();

        $this->mostrar('tienda/carrito', [
            'mensaje' => $flash !== null ? new Mensaje($flash['tipo'], $flash['texto']) : null,
            'contenido' => $this->carrito->contenido(),
        ]);
    }

    /** Patrón Post/Redirect/Get: cada acción guarda un mensaje y redirige. */
    private function procesarAccion(): never
    {
        if ($this->peticion->tiene('agregar')) {
            $productoId = $this->peticion->entero('producto_id');

            $this->intentar(
                fn () => $this->carrito->agregar(
                    $productoId,
                    $this->peticion->texto('talla'),
                    $this->peticion->enteroValido('cantidad')
                ),
                '¡Producto agregado correctamente al carrito!',
                'carrito.php',
                'ver.php?id=' . $productoId
            );
        }

        if ($this->peticion->tiene('editar')) {
            $this->intentar(
                fn () => $this->carrito->editar(
                    $this->peticion->entero('inventario_anterior'),
                    $this->peticion->entero('producto_id'),
                    $this->peticion->entero('nuevo_inventario'),
                    $this->peticion->enteroValido('cantidad')
                ),
                'Producto actualizado correctamente.'
            );
        }

        if ($this->peticion->tiene('eliminar')) {
            $this->intentar(
                fn () => $this->carrito->eliminar($this->peticion->entero('inventario_id')),
                'Producto eliminado del carrito.'
            );
        }

        $this->redirigir('carrito.php');
    }

    private function intentar(
        callable $accion,
        string $mensajeExito,
        string $siSaleBien = 'carrito.php',
        string $siFalla = 'carrito.php'
    ): never {
        try {
            $accion();
            $this->sesion->mensaje('success', $mensajeExito);
            $this->redirigir($siSaleBien);
        } catch (\Throwable $error) {
            $this->sesion->mensaje('danger', $this->mensajeDeError($error, 'No fue posible actualizar el carrito.'));
            $this->redirigir($siFalla);
        }
    }
}
