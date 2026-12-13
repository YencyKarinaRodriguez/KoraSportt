<?php

declare(strict_types=1);

namespace KoraSport\Domain\Exception;

/** No se puede eliminar un cliente que tiene pedidos asociados. */
final class ClienteConPedidosException extends ReglaDeNegocioException
{
    public function __construct()
    {
        parent::__construct('No se puede eliminar este cliente porque tiene pedidos asociados.');
    }
}
