<?php

declare(strict_types=1);

namespace KoraSport\Tests\Dobles;

/**
 * "Base de datos" en memoria para las pruebas.
 * Cada propiedad equivale a una tabla: id => fila.
 */
final class MemoriaBD
{
    /** @var array<int, array<string, mixed>> */
    public array $categorias = [];
    public array $productos = [];
    public array $imagenes = [];
    public array $inventario = [];
    public array $clientes = [];
    public array $pedidos = [];
    public array $detallePedidos = [];
    public array $ventas = [];
    public array $detalleVentas = [];

    private int $secuencia = 100;

    public function siguienteId(): int
    {
        return ++$this->secuencia;
    }

    /** @return array<string, array> copia de todas las tablas (para simular rollback) */
    public function instantanea(): array
    {
        return get_object_vars($this);
    }

    public function restaurar(array $instantanea): void
    {
        foreach ($instantanea as $tabla => $filas) {
            $this->$tabla = $filas;
        }
    }
}
