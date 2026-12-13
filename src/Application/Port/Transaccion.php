<?php

declare(strict_types=1);

namespace KoraSport\Application\Port;

/** Puerto de salida: ejecutar varias operaciones como una sola unidad (todo o nada). */
interface Transaccion
{
    /**
     * @template T
     * @param callable(): T $operacion
     * @return T
     */
    public function ejecutar(callable $operacion): mixed;
}
