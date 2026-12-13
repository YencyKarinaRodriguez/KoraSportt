<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use KoraSport\Domain\Model\ImagenProducto;
use KoraSport\Domain\Repository\ImagenProductoRepository;

final class MySqlImagenProductoRepository implements ImagenProductoRepository
{
    private const COLUMNAS = 'id, producto_id, nombre_archivo, ruta, orden';

    public function __construct(private readonly BaseDeDatos $bd)
    {
    }

    public function listarPorProducto(int $productoId): array
    {
        $filas = $this->bd->consultar(
            'SELECT ' . self::COLUMNAS . ' FROM producto_imagenes WHERE producto_id = ? ORDER BY orden, id',
            [$productoId]
        );

        return array_map([self::class, 'mapear'], $filas);
    }

    public function listarPorProductos(array $productosIds): array
    {
        if ($productosIds === []) {
            return [];
        }

        $marcadores = implode(', ', array_fill(0, count($productosIds), '?'));
        $filas = $this->bd->consultar(
            'SELECT ' . self::COLUMNAS . " FROM producto_imagenes
             WHERE producto_id IN ($marcadores)
             ORDER BY producto_id, orden, id",
            array_map('intval', array_values($productosIds))
        );

        $agrupadas = [];
        foreach ($filas as $fila) {
            $imagen = self::mapear($fila);
            $agrupadas[$imagen->productoId][] = $imagen;
        }

        return $agrupadas;
    }

    public function agregar(int $productoId, string $nombreArchivo, string $ruta, int $orden): void
    {
        $this->bd->ejecutar(
            'INSERT INTO producto_imagenes (producto_id, nombre_archivo, ruta, orden) VALUES (?, ?, ?, ?)',
            [$productoId, $nombreArchivo, $ruta, $orden]
        );
    }

    public function eliminar(int $imagenId, int $productoId): void
    {
        $this->bd->ejecutar(
            'DELETE FROM producto_imagenes WHERE id = ? AND producto_id = ?',
            [$imagenId, $productoId]
        );
    }

    public function reordenar(int $productoId): void
    {
        $orden = 1;

        foreach ($this->listarPorProducto($productoId) as $imagen) {
            $this->bd->ejecutar('UPDATE producto_imagenes SET orden = ? WHERE id = ?', [$orden++, $imagen->id]);
        }
    }

    /** @param array<string, mixed> $f */
    private static function mapear(array $f): ImagenProducto
    {
        return new ImagenProducto(
            (int) $f['id'],
            (int) $f['producto_id'],
            (string) $f['nombre_archivo'],
            (string) $f['ruta'],
            (int) $f['orden']
        );
    }
}
