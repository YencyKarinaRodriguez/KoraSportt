<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Admin;

use KoraSport\Application\Venta\ConsultarVentas;
use KoraSport\Infrastructure\Http\Controller\Controlador;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;

/** Módulo "Ventas" del panel (HU05). */
final class VentaController extends Controlador
{
    public function __construct(
        Peticion $peticion,
        Vista $vista,
        private readonly ConsultarVentas $ventas
    ) {
        parent::__construct($peticion, $vista);
    }

    public function index(): void
    {
        $this->vista->mostrar('admin/ventas/index', [
            'seccion' => 'ventas',
            'cantidadVentas' => $this->ventas->cantidad(),
            'totalVentas' => $this->ventas->totalAcumulado(),
            'ventas' => $this->ventas->listar(),
        ]);
    }
}
