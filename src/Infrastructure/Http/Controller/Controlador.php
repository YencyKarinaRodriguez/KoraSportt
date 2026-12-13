<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller;

use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;

/** Clase base de los controladores (adaptadores de entrada HTTP). */
abstract class Controlador
{
    public function __construct(
        protected readonly Peticion $peticion,
        protected readonly Vista $vista
    ) {
    }

    protected function redirigir(string $destino): never
    {
        header('Location: ' . $destino);
        exit;
    }

    /**
     * Mensaje que verá el usuario ante un error:
     *  - regla de negocio: su propio mensaje (ya está redactado para el usuario).
     *  - error técnico (BD caída, SQL...): mensaje genérico; el detalle va al log de PHP.
     */
    protected function mensajeDeError(\Throwable $error, string $mensajeGenerico): string
    {
        if ($error instanceof ReglaDeNegocioException) {
            return $error->getMessage();
        }

        error_log('[KORA SPORT] ' . $error::class . ': ' . $error->getMessage()
            . ' en ' . $error->getFile() . ':' . $error->getLine());

        return $mensajeGenerico;
    }
}
