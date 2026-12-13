<?php

declare(strict_types=1);

namespace KoraSport\Application\Producto;

use KoraSport\Application\Dto\ArchivoSubido;
use KoraSport\Application\Port\AlmacenImagenes;
use KoraSport\Application\Port\Transaccion;
use KoraSport\Domain\Exception\ReglaDeNegocioException;
use KoraSport\Domain\Model\Genero;
use KoraSport\Domain\Model\ImagenProducto;
use KoraSport\Domain\Model\Precio;
use KoraSport\Domain\Model\Producto;
use KoraSport\Domain\Model\TallaInventario;
use KoraSport\Domain\Repository\CategoriaRepository;
use KoraSport\Domain\Repository\ImagenProductoRepository;
use KoraSport\Domain\Repository\InventarioRepository;
use KoraSport\Domain\Repository\ProductoRepository;

/**
 * Caso de uso HU01 + HU02: registrar o modificar un producto con sus
 * fotografías (1 a 5) y su inventario por talla.
 */
final class GuardarProducto
{
    public function __construct(
        private readonly ProductoRepository $productos,
        private readonly CategoriaRepository $categorias,
        private readonly InventarioRepository $inventario,
        private readonly ImagenProductoRepository $imagenes,
        private readonly AlmacenImagenes $almacen,
        private readonly Transaccion $transaccion,
        private readonly int $tamanoMaximoBytes,
        private readonly int $minimoImagenes = 1,
        private readonly int $maximoImagenes = 5
    ) {
    }

    /** @return int id del producto guardado */
    public function ejecutar(GuardarProductoComando $comando): int
    {
        $tallas = $this->validarTallas($comando->tallas);
        $this->validarArchivos($comando->archivos);
        $producto = $this->construirProducto($comando);

        if (count($tallas) === 0) {
            throw new ReglaDeNegocioException('Debes registrar al menos una talla y su cantidad.');
        }

        if ($comando->esActualizacion && $comando->productoId <= 0) {
            throw new ReglaDeNegocioException('No se recibió un ID válido para actualizar el producto.');
        }

        $this->almacen->prepararDirectorio();

        $imagenesActuales = $comando->esActualizacion
            ? $this->imagenes->listarPorProducto($comando->productoId)
            : [];

        $imagenesAEliminar = $this->seleccionarImagenesAEliminar($imagenesActuales, $comando->imagenesEliminar);
        $this->validarCantidadDeImagenes(
            count($imagenesActuales) - count($imagenesAEliminar) + count($comando->archivos)
        );

        if (!$this->categorias->existe($producto->categoriaId)) {
            throw new ReglaDeNegocioException('La categoría seleccionada no existe.');
        }

        $archivosGuardados = [];

        try {
            $productoId = $this->transaccion->ejecutar(
                function () use ($comando, $producto, $tallas, $imagenesAEliminar, &$archivosGuardados): int {
                    $productoId = $this->guardarDatosBasicos($comando, $producto);

                    foreach ($tallas as $talla) {
                        $this->inventario->guardarTalla($productoId, $talla);
                    }

                    foreach ($imagenesAEliminar as $imagen) {
                        $this->imagenes->eliminar($imagen->id, $productoId);
                    }

                    $orden = count($this->imagenes->listarPorProducto($productoId)) + 1;

                    foreach ($comando->archivos as $archivo) {
                        $guardada = $this->almacen->guardar($archivo);
                        $archivosGuardados[] = $guardada->ruta;
                        $this->imagenes->agregar($productoId, $guardada->nombreArchivo, $guardada->ruta, $orden++);
                    }

                    $this->imagenes->reordenar($productoId);

                    return $productoId;
                }
            );
        } catch (\Throwable $error) {
            // Si algo falla, no deben quedar fotografías huérfanas en el disco
            foreach ($archivosGuardados as $ruta) {
                $this->almacen->eliminar($ruta);
            }
            throw $error;
        }

        // Las fotos quitadas se borran del disco solo cuando la BD ya confirmó el cambio
        foreach ($imagenesAEliminar as $imagen) {
            $this->almacen->eliminar($imagen->ruta);
        }

        return $productoId;
    }

    private function guardarDatosBasicos(GuardarProductoComando $comando, Producto $producto): int
    {
        if (!$comando->esActualizacion) {
            return $this->productos->registrar($producto);
        }

        if (!$this->productos->existeActivo($comando->productoId)) {
            throw new ReglaDeNegocioException('El producto que intentas actualizar no existe.');
        }

        $this->productos->actualizar($producto);
        // Las tallas que no vengan en el formulario quedan con 0 unidades
        $this->inventario->reiniciarExistencias($comando->productoId);

        return $comando->productoId;
    }

    /**
     * @param array<int, array{talla: string, cantidad: string}> $filas
     * @return TallaInventario[]
     */
    private function validarTallas(array $filas): array
    {
        $tallas = [];

        foreach ($filas as $fila) {
            $talla = TallaInventario::desdeFormulario($fila['talla'], $fila['cantidad']);

            if (isset($tallas[$talla->clave()])) {
                throw new ReglaDeNegocioException('No puedes registrar la misma talla dos veces.');
            }

            $tallas[$talla->clave()] = $talla;
        }

        return array_values($tallas);
    }

    /** @param ArchivoSubido[] $archivos */
    private function validarArchivos(array $archivos): void
    {
        $megas = (int) round($this->tamanoMaximoBytes / (1024 * 1024));

        foreach ($archivos as $archivo) {
            if (!$archivo->cargaExitosa) {
                throw new ReglaDeNegocioException('Ocurrió un error al cargar una fotografía.');
            }

            if ($archivo->tamanoBytes > $this->tamanoMaximoBytes) {
                throw new ReglaDeNegocioException("Máximo {$megas} MB por fotografía.");
            }

            if (!$archivo->esTipoPermitido()) {
                throw new ReglaDeNegocioException('Solo se permiten imágenes JPG, PNG o WEBP.');
            }
        }
    }

    private function construirProducto(GuardarProductoComando $comando): Producto
    {
        $nombre = trim($comando->nombre);
        $referencia = trim($comando->referencia);
        $genero = Genero::tryFrom($comando->genero);
        $precioCompra = Precio::desdeTexto($comando->precioCompra);
        $precioVenta = Precio::desdeTexto($comando->precioVenta);

        if (
            $nombre === ''
            || $referencia === ''
            || $comando->categoriaId <= 0
            || $genero === null
            || $precioCompra === null
            || $precioVenta === null
        ) {
            throw new ReglaDeNegocioException('Completa correctamente todos los campos obligatorios.');
        }

        return new Producto(
            $comando->esActualizacion ? $comando->productoId : null,
            $nombre,
            $referencia,
            $comando->categoriaId,
            $genero,
            trim($comando->descripcion),
            $precioCompra,
            $precioVenta
        );
    }

    /**
     * @param ImagenProducto[] $actuales
     * @param int[]            $idsSolicitados
     * @return ImagenProducto[]
     */
    private function seleccionarImagenesAEliminar(array $actuales, array $idsSolicitados): array
    {
        $porId = [];
        foreach ($actuales as $imagen) {
            $porId[$imagen->id] = $imagen;
        }

        $seleccionadas = [];
        foreach (array_unique(array_map('intval', $idsSolicitados)) as $id) {
            if (!isset($porId[$id])) {
                throw new ReglaDeNegocioException('Una de las fotografías seleccionadas no es válida.');
            }
            $seleccionadas[] = $porId[$id];
        }

        return $seleccionadas;
    }

    private function validarCantidadDeImagenes(int $total): void
    {
        if ($total < $this->minimoImagenes) {
            throw new ReglaDeNegocioException('Cada producto debe tener al menos una fotografía.');
        }

        if ($total > $this->maximoImagenes) {
            throw new ReglaDeNegocioException(
                "Cada producto puede tener máximo {$this->maximoImagenes} fotografías. Quita algunas o selecciona menos."
            );
        }
    }
}
