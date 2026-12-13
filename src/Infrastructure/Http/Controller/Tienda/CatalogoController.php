<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Tienda;

use KoraSport\Application\Producto\ConsultarProductos;
use KoraSport\Application\Tienda\Carrito;
use KoraSport\Infrastructure\Http\Mensaje;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;
use KoraSport\Infrastructure\Session\SesionTienda;

/** Catálogo y detalle de producto en la tienda (HU07). */
final class CatalogoController extends ControladorTienda
{
    public function __construct(
        Peticion $peticion,
        Vista $vista,
        SesionTienda $sesion,
        Carrito $carrito,
        private readonly ConsultarProductos $productos
    ) {
        parent::__construct($peticion, $vista, $sesion, $carrito);
    }

    public function index(): void
    {
        $this->mostrar('tienda/catalogo', [
            'catalogo' => $this->productos->catalogo(),
        ]);
    }

    public function ver(): void
    {
        $detalle = $this->productos->detalle($this->peticion->enteroConsulta('id'));

        if ($detalle === null) {
            $this->redirigir('index.php');
        }

        $flash = $this->sesion->tomarMensaje();

        $this->mostrar('tienda/producto', [
            'detalle' => $detalle,
            'mensaje' => $flash !== null ? new Mensaje($flash['tipo'], $flash['texto']) : null,
        ]);
    }
}
