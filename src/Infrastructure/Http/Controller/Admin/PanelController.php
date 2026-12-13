<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Admin;

use KoraSport\Application\Panel\ObtenerResumenPanel;
use KoraSport\Infrastructure\Http\Controller\Controlador;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;

/** Página de inicio del panel administrativo. */
final class PanelController extends Controlador
{
    public function __construct(
        Peticion $peticion,
        Vista $vista,
        private readonly ObtenerResumenPanel $obtenerResumen
    ) {
        parent::__construct($peticion, $vista);
    }

    public function inicio(): void
    {
        $this->vista->mostrar('admin/inicio', [
            'seccion' => 'inicio',
            'resumen' => $this->obtenerResumen->ejecutar(),
        ]);
    }
}
