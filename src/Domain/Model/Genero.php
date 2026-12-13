<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/** Género al que está dirigido un producto. */
enum Genero: string
{
    case DAMA = 'dama';
    case CABALLERO = 'caballero';

    public function etiqueta(): string
    {
        return ucfirst($this->value);
    }
}
