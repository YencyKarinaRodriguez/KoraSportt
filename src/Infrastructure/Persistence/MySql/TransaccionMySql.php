<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use KoraSport\Application\Port\Transaccion;

/** Adaptador: transacción de MySQL (commit si todo sale bien, rollback si algo falla). */
final class TransaccionMySql implements Transaccion
{
    public function __construct(private readonly BaseDeDatos $bd)
    {
    }

    public function ejecutar(callable $operacion): mixed
    {
        $conexion = $this->bd->conexion();
        $conexion->begin_transaction();

        try {
            $resultado = $operacion();
            $conexion->commit();

            return $resultado;
        } catch (\Throwable $error) {
            $conexion->rollback();
            throw $error;
        }
    }
}
