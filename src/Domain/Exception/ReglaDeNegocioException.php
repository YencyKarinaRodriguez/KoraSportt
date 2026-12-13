<?php

declare(strict_types=1);

namespace KoraSport\Domain\Exception;

/**
 * Se lanza cuando una regla del negocio no se cumple.
 * Su mensaje está pensado para mostrarse directamente al usuario.
 */
class ReglaDeNegocioException extends \DomainException
{
}
