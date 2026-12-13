<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Admin;

use KoraSport\Application\Dto\DetalleProducto;
use KoraSport\Application\Producto\ConsultarProductos;
use KoraSport\Application\Producto\DesactivarProducto;
use KoraSport\Application\Producto\GuardarProducto;
use KoraSport\Application\Producto\GuardarProductoComando;
use KoraSport\Domain\Model\TallaInventario;
use KoraSport\Infrastructure\Http\Controller\Controlador;
use KoraSport\Infrastructure\Http\Mensaje;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;

/** Módulo "Productos" del panel (HU01, HU02). */
final class ProductoController extends Controlador
{
    private const MENSAJES = [
        'registrado' => '¡Producto registrado correctamente!',
        'actualizado' => '¡Producto actualizado correctamente!',
        'eliminado' => 'Producto eliminado correctamente.',
    ];

    public function __construct(
        Peticion $peticion,
        Vista $vista,
        private readonly ConsultarProductos $consultar,
        private readonly GuardarProducto $guardar,
        private readonly DesactivarProducto $desactivar,
        private readonly int $tamanoMaximoBytes,
        private readonly int $maximoImagenes
    ) {
        parent::__construct($peticion, $vista);
    }

    /** productos/index.php: formulario + listado. */
    public function index(): void
    {
        $mensaje = $this->mensajeDeRedireccion();
        $productoId = $this->peticion->enteroConsulta('editar');
        $edicion = $productoId > 0 ? $this->consultar->detalle($productoId) : null;
        $modoEdicion = $edicion !== null;

        if ($productoId > 0 && $edicion === null) {
            $mensaje = Mensaje::error('El producto no existe o ya está desactivado.');
            $productoId = 0;
        }

        if ($this->peticion->esPost()) {
            $accion = $this->peticion->texto('accion');

            if ($accion === 'desactivar') {
                $mensaje = $this->procesarDesactivacion();
            } elseif ($accion === 'registrar' || $accion === 'actualizar') {
                $comando = $this->comandoDesdeFormulario($accion === 'actualizar');
                $mensaje = $this->procesarGuardado($comando);

                // Si falló una edición, el formulario sigue en modo edición
                if ($comando->esActualizacion) {
                    $modoEdicion = true;
                    $productoId = $comando->productoId;
                    $edicion = $this->consultar->detalle($productoId);
                }
            }
        }

        $this->vista->mostrar('admin/productos/index', [
            'seccion' => 'productos',
            'mensaje' => $mensaje,
            'modoEdicion' => $modoEdicion,
            'productoId' => $productoId,
            'edicion' => $edicion,
            'formulario' => $this->peticion->esPost() ? $this->peticion->datosFormulario() : [],
            'filasTallas' => $this->filasDeTallas($modoEdicion, $edicion),
            'categorias' => $this->consultar->categorias(),
            'productos' => $this->consultar->listarActivos(),
            'tamanoMaximoMb' => (int) round($this->tamanoMaximoBytes / (1024 * 1024)),
            'maximoImagenes' => $this->maximoImagenes,
        ]);
    }

    /** productos/ver.php: detalle de un producto. */
    public function ver(): void
    {
        $detalle = $this->consultar->detalle($this->peticion->enteroConsulta('id'));

        if ($detalle === null) {
            $this->redirigir('index.php');
        }

        $this->vista->mostrar('admin/productos/ver', [
            'seccion' => 'productos',
            'detalle' => $detalle,
        ]);
    }

    private function procesarDesactivacion(): Mensaje
    {
        try {
            $this->desactivar->ejecutar($this->peticion->entero('producto_id'));
            $this->redirigir('index.php?mensaje=eliminado');
        } catch (\Throwable $error) {
            return Mensaje::error($this->mensajeDeError($error, 'No fue posible eliminar el producto.'));
        }
    }

    private function procesarGuardado(GuardarProductoComando $comando): Mensaje
    {
        try {
            $this->guardar->ejecutar($comando);
            $this->redirigir('index.php?mensaje=' . ($comando->esActualizacion ? 'actualizado' : 'registrado'));
        } catch (\Throwable $error) {
            return Mensaje::error($this->mensajeDeError(
                $error,
                'No fue posible guardar el producto. Verifica los datos e inténtalo nuevamente.'
            ));
        }
    }

    private function comandoDesdeFormulario(bool $esActualizacion): GuardarProductoComando
    {
        $tallas = $this->peticion->arreglo('tallas');
        $cantidades = $this->peticion->arreglo('cantidades');

        $filas = [];
        foreach ($tallas as $i => $talla) {
            $filas[] = [
                'talla' => is_scalar($talla) ? (string) $talla : '',
                'cantidad' => is_scalar($cantidades[$i] ?? null) ? (string) $cantidades[$i] : '',
            ];
        }

        return new GuardarProductoComando(
            $esActualizacion,
            $this->peticion->entero('producto_id'),
            $this->peticion->texto('nombre'),
            $this->peticion->texto('referencia'),
            $this->peticion->entero('categoria_id'),
            $this->peticion->texto('genero'),
            $this->peticion->texto('descripcion'),
            $this->peticion->texto('precio_compra'),
            $this->peticion->texto('precio_venta'),
            $filas,
            array_map('intval', $this->peticion->arreglo('imagenes_eliminar')),
            $this->peticion->archivos('imagenes')
        );
    }

    /**
     * Filas del bloque "Inventario por tallas":
     * lo enviado en el formulario, lo guardado en la BD o una fila vacía.
     *
     * @return array<int, array{talla: string, cantidad: string}>
     */
    private function filasDeTallas(bool $modoEdicion, ?DetalleProducto $edicion): array
    {
        if ($this->peticion->tiene('tallas')) {
            $cantidades = $this->peticion->arreglo('cantidades');

            return array_map(
                static fn ($talla, $i): array => [
                    'talla' => (string) $talla,
                    'cantidad' => (string) ($cantidades[$i] ?? ''),
                ],
                $this->peticion->arreglo('tallas'),
                array_keys($this->peticion->arreglo('tallas'))
            );
        }

        if ($modoEdicion && $edicion !== null) {
            return array_map(
                static fn (TallaInventario $t): array => [
                    'talla' => $t->talla,
                    'cantidad' => (string) $t->cantidadDisponible,
                ],
                $edicion->tallas
            );
        }

        return [['talla' => '', 'cantidad' => '']];
    }

    private function mensajeDeRedireccion(): ?Mensaje
    {
        $clave = $this->peticion->consulta('mensaje');

        return isset(self::MENSAJES[$clave]) ? Mensaje::exito(self::MENSAJES[$clave]) : null;
    }
}
