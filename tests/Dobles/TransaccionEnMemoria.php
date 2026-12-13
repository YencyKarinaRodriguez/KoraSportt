<?php

declare(strict_types=1);

namespace KoraSport\Tests\Dobles;

use KoraSport\Application\Port\Transaccion;

/** Simula commit/rollback: si la operación falla, restaura las tablas. */
final class TransaccionEnMemoria implements Transaccion
{
    public function __construct(private readonly MemoriaBD $bd)
    {
    }

    public function ejecutar(callable $operacion): mixed
    {
        $copia = $this->bd->instantanea();

        try {
            return $operacion();
        } catch (\Throwable $error) {
            $this->bd->restaurar($copia);
            throw $error;
        }
    }
}
