<?php
/**
 * @var string $seccion
 * @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje
 * @var bool $modoEdicion
 * @var int $productoId
 * @var \KoraSport\Application\Dto\DetalleProducto|null $edicion
 * @var array<string, mixed> $formulario   datos enviados (para no perder lo escrito)
 * @var array<int, array{talla: string, cantidad: string}> $filasTallas
 * @var \KoraSport\Domain\Model\Categoria[] $categorias
 * @var \KoraSport\Domain\Model\Producto[] $productos
 * @var int $tamanoMaximoMb
 * @var int $maximoImagenes
 */
$producto = $edicion?->producto;

/** Valor de un campo: lo enviado en el formulario o, si no, lo guardado. */
$valor = static fn (string $campo, mixed $guardado = ''): mixed =>
    $formulario[$campo] ?? $guardado;

$categoriaSeleccionada = (string) $valor('categoria_id', $producto?->categoriaId ?? '');
$generoSeleccionado = (string) $valor('genero', $producto?->genero->value ?? '');
?>
<?= $this->parcial('admin/_layout/encabezado', ['seccion' => $seccion, 'titulo' => 'Productos']) ?>

<main class="main-content">

    <?= $this->parcial('admin/_layout/barra_superior', [
        'titulo' => 'Gestión de productos',
        'subtitulo' => 'Administración del inventario de KORA SPORT',
    ]) ?>

    <section class="dashboard">

        <div class="section-heading">
            <div>
                <h4>Productos</h4>
                <p>Registra y administra los productos de tu tienda.</p>
            </div>
        </div>

        <?= $this->parcial('admin/_layout/alerta', ['mensaje' => $mensaje]) ?>

        <!-- FORMULARIO DE REGISTRO / EDICIÓN -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">

                <h5 class="mb-4">
                    <i class="bi bi-<?= $modoEdicion ? 'pencil-square' : 'plus-circle' ?>"></i>
                    <?= $modoEdicion ? 'Editar producto' : 'Registrar nuevo producto' ?>
                </h5>

                <?php if ($modoEdicion && $producto !== null): ?>
                    <div class="alert alert-info">
                        Estás modificando el producto:
                        <strong><?= e($producto->nombre) ?></strong>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" id="formulario-producto"
                      data-maximo-imagenes="<?= $maximoImagenes ?>">

                    <input type="hidden" name="accion" value="<?= $modoEdicion ? 'actualizar' : 'registrar' ?>">

                    <?php if ($modoEdicion): ?>
                        <input type="hidden" name="producto_id" value="<?= $productoId ?>">
                    <?php endif; ?>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label" for="nombre">Nombre del producto *</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required
                                   value="<?= e($valor('nombre', $producto?->nombre)) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="referencia">Referencia *</label>
                            <input type="text" name="referencia" id="referencia" class="form-control" required
                                   value="<?= e($valor('referencia', $producto?->referencia)) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="categoria_id">Categoría *</label>
                            <select name="categoria_id" id="categoria_id" class="form-select" required>
                                <option value="">Seleccionar categoría</option>
                                <?php foreach ($categorias as $categoria): ?>
                                    <option value="<?= $categoria->id ?>"
                                        <?= $categoriaSeleccionada === (string) $categoria->id ? 'selected' : '' ?>>
                                        <?= e($categoria->nombre) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="genero">Género *</label>
                            <select name="genero" id="genero" class="form-select" required>
                                <option value="">Seleccionar género</option>
                                <?php foreach (\KoraSport\Domain\Model\Genero::cases() as $genero): ?>
                                    <option value="<?= $genero->value ?>"
                                        <?= $generoSeleccionado === $genero->value ? 'selected' : '' ?>>
                                        <?= $genero->etiqueta() ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="descripcion">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="3"><?= e($valor('descripcion', $producto?->descripcion)) ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="precio_compra">Precio de compra *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" name="precio_compra" id="precio_compra"
                                       class="form-control precio-cop" inputmode="numeric"
                                       placeholder="Ejemplo: 120.000" required
                                       value="<?= e(precio_formulario($valor('precio_compra', $producto?->precioCompra))) ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="precio_venta">Precio de venta *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" name="precio_venta" id="precio_venta"
                                       class="form-control precio-cop" inputmode="numeric"
                                       placeholder="Ejemplo: 150.000" required
                                       value="<?= e(precio_formulario($valor('precio_venta', $producto?->precioVenta))) ?>">
                            </div>
                        </div>

                    </div>

                    <hr class="my-4">

                    <!-- FOTOGRAFÍAS -->
                    <div class="mb-4">

                        <h5>Fotografías del producto</h5>

                        <p class="text-muted mb-3">
                            Puedes cargar entre 1 y <?= $maximoImagenes ?> fotografías. Formatos permitidos:
                            JPG, PNG y WEBP. Máximo <?= $tamanoMaximoMb ?> MB por fotografía.
                        </p>

                        <?php if ($modoEdicion && $edicion !== null && count($edicion->imagenes) > 0): ?>

                            <label class="form-label fw-semibold">Fotografías actuales</label>

                            <div class="row g-3 mb-3">
                                <?php foreach ($edicion->imagenes as $imagen): ?>
                                    <div class="col-6 col-md-3 col-lg-2">
                                        <div class="border rounded p-2 h-100">
                                            <img src="<?= e($imagen->ruta) ?>" alt="Fotografía del producto"
                                                 class="img-fluid rounded mb-2 miniatura-formulario">

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="imagenes_eliminar[]"
                                                       value="<?= $imagen->id ?>"
                                                       id="imagen<?= $imagen->id ?>">
                                                <label class="form-check-label small" for="imagen<?= $imagen->id ?>">
                                                    Eliminar
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        <?php endif; ?>

                        <label class="form-label fw-semibold" for="imagenes">
                            <?= $modoEdicion ? 'Agregar fotografías nuevas' : 'Seleccionar fotografías *' ?>
                        </label>

                        <input type="file" name="imagenes[]" id="imagenes" class="form-control"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               multiple <?= !$modoEdicion ? 'required' : '' ?>>

                        <small class="text-muted">
                            Selecciona varias fotografías manteniendo presionada la tecla Ctrl.
                            En la edición, las fotografías actuales se conservan si no las eliminas.
                        </small>

                        <div id="vista-previa" class="row g-3 mt-2"></div>
                    </div>

                    <hr class="my-4">

                    <!-- INVENTARIO POR TALLAS -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5>Inventario por tallas</h5>
                            <p class="text-muted mb-0">Indica cada talla y cuántas unidades tienes disponibles.</p>
                        </div>

                        <button type="button" class="btn btn-outline-success" id="agregar-talla">
                            <i class="bi bi-plus-lg"></i> Agregar talla
                        </button>
                    </div>

                    <div id="contenedor-tallas">
                        <?php foreach ($filasTallas as $fila): ?>
                            <div class="row g-2 mb-2 fila-talla">
                                <div class="col-5 col-md-5">
                                    <input type="text" name="tallas[]" class="form-control"
                                           placeholder="Ejemplo: 38 o 38EUR" maxlength="10"
                                           value="<?= e($fila['talla']) ?>">
                                </div>
                                <div class="col-5 col-md-5">
                                    <input type="number" name="cantidades[]" class="form-control"
                                           placeholder="Cantidad" min="0" step="1"
                                           value="<?= e($fila['cantidad']) ?>">
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-outline-danger eliminar-talla"
                                            title="Quitar talla">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <hr class="my-4">

                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save"></i>
                        <?= $modoEdicion ? 'Guardar cambios' : 'Guardar producto' ?>
                    </button>

                    <?php if ($modoEdicion): ?>
                        <a href="index.php" class="btn btn-secondary px-4">Cancelar</a>
                    <?php endif; ?>

                </form>

            </div>
        </div>

        <!-- LISTADO -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h5 class="mb-4">
                    <i class="bi bi-box-seam"></i>
                    Productos registrados
                </h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Referencia</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Género</th>
                                <th>Precio venta</th>
                                <th>Existencias</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $item): ?>
                                <tr>
                                    <td>
                                        <?php if ($item->imagenPrincipal !== null): ?>
                                            <img src="<?= e($item->imagenPrincipal) ?>" alt="Producto" class="miniatura-tabla">
                                        <?php else: ?>
                                            <span class="text-muted small">Sin foto</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($item->referencia) ?></td>
                                    <td><?= e($item->nombre) ?></td>
                                    <td><?= e($item->categoria) ?></td>
                                    <td><?= e($item->genero->etiqueta()) ?></td>
                                    <td><?= precio($item->precioVenta) ?></td>
                                    <td><?= $item->existencias ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="ver.php?id=<?= $item->id ?>"
                                               class="btn btn-sm btn-outline-success" title="Ver producto">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="index.php?editar=<?= $item->id ?>"
                                               class="btn btn-sm btn-outline-primary" title="Editar producto">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form method="POST" action="index.php"
                                                  data-confirmar="¿Estás seguro de que deseas eliminar este producto? Ya no aparecerá en el listado, pero se conservará su historial.">
                                                <input type="hidden" name="accion" value="desactivar">
                                                <input type="hidden" name="producto_id" value="<?= $item->id ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar producto">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (count($productos) === 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Todavía no hay productos registrados.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </section>

</main>

<?= $this->parcial('admin/_layout/pie', ['scripts' => ['admin/productos.js']]) ?>
