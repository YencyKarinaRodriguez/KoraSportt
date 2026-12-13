<?php

declare(strict_types=1);

namespace KoraSport\Application\Port;

use KoraSport\Application\Dto\ArchivoSubido;
use KoraSport\Application\Dto\ImagenAlmacenada;

/** Puerto de salida: dónde se guardan físicamente las fotografías. */
interface AlmacenImagenes
{
    public function prepararDirectorio(): void;

    public function guardar(ArchivoSubido $archivo): ImagenAlmacenada;

    /** Borra el archivo a partir de la ruta guardada en la base de datos. */
    public function eliminar(string $ruta): void;
}
