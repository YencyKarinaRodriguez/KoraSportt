<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Tienda;

use KoraSport\Application\Tienda\Carrito;
use KoraSport\Infrastructure\Http\Controller\Controlador;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;
use KoraSport\Infrastructure\Session\SesionTienda;

/** Base de las páginas de la tienda: todas usan sesión y muestran el carrito en el menú. */
abstract class ControladorTienda extends Controlador
{
    public function __construct(
        Peticion $peticion,
        Vista $vista,
        protected readonly SesionTienda $sesion,
        protected readonly Carrito $carrito
    ) {
        parent::__construct($peticion, $vista);
        $this->sesion->iniciar();
    }

    /**
     * Muestra una vista de la tienda agregando los datos del menú superior.
     *
     * @param array<string, mixed> $datos
     */
    protected function mostrar(string $plantilla, array $datos = []): void
    {
        $this->vista->mostrar($plantilla, $datos + [
            'clienteNombre' => $this->sesion->clienteNombre(),
            'cantidadCarrito' => $this->carrito->cantidadDeArticulos(),
        ]);
    }
}
