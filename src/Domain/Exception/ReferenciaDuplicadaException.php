<?php

declare(strict_types=1);

namespace KoraSport\Domain\Exception;

/** Ya existe un producto con la misma referencia (clave única). */
final class ReferenciaDuplicadaException extends ReglaDeNegocioException
{
    public function __construct()
    {
        parent::__construct('La referencia ya está registrada. Verifica los datos.');
    }
}
