<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Storage;

use KoraSport\Application\Dto\ArchivoSubido;
use KoraSport\Application\Dto\ImagenAlmacenada;
use KoraSport\Application\Port\AlmacenImagenes;
use KoraSport\Domain\Exception\ReglaDeNegocioException;

/**
 * Adaptador: guarda las fotografías en la carpeta uploads/productos del proyecto.
 *
 * En la base de datos se guarda la ruta relativa "../uploads/productos/archivo.jpg",
 * que funciona desde /productos y desde /tienda (ambas están un nivel por debajo de la raíz).
 */
final class AlmacenImagenesLocal implements AlmacenImagenes
{
    public function __construct(
        private readonly string $directorio,
        private readonly string $rutaPublica
    ) {
    }

    public function prepararDirectorio(): void
    {
        if (!is_dir($this->directorio) && !mkdir($this->directorio, 0755, true)) {
            throw new ReglaDeNegocioException('No se pudo preparar la carpeta de imágenes.');
        }
    }

    public function guardar(ArchivoSubido $archivo): ImagenAlmacenada
    {
        // Nombre aleatorio: evita choques y que se adivinen los archivos
        $nombre = bin2hex(random_bytes(16)) . '.' . $archivo->extension();
        $destino = rtrim($this->directorio, '/\\') . DIRECTORY_SEPARATOR . $nombre;

        if (!$this->mover($archivo->rutaTemporal, $destino)) {
            throw new ReglaDeNegocioException('No se pudo guardar una de las fotografías.');
        }

        return new ImagenAlmacenada($nombre, $this->rutaPublica . $nombre);
    }

    public function eliminar(string $ruta): void
    {
        $archivo = $this->rutaFisica($ruta);

        if ($archivo !== null && is_file($archivo)) {
            unlink($archivo);
        }
    }

    private function mover(string $origen, string $destino): bool
    {
        return is_uploaded_file($origen)
            ? move_uploaded_file($origen, $destino)
            : false;
    }

    /** "../uploads/productos/x.jpg" -> ruta absoluta dentro del proyecto (o null si es sospechosa). */
    private function rutaFisica(string $ruta): ?string
    {
        $nombre = basename($ruta);

        if ($nombre === '' || $nombre === '.' || $nombre === '..') {
            return null;
        }

        return rtrim($this->directorio, '/\\') . DIRECTORY_SEPARATOR . $nombre;
    }
}
