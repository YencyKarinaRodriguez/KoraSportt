<?php

declare(strict_types=1);

namespace KoraSport\Domain\Exception;

/** El registro solicitado (producto, cliente, pedido...) no existe. */
final class RecursoNoEncontradoException extends ReglaDeNegocioException
{
}
