<?php
/**
 * @var \KoraSport\Application\Dto\DetalleProducto $detalle
 * @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje
 * @var string|null $clienteNombre
 * @var int $cantidadCarrito
 */
$producto = $detalle->producto;
$existencias = $detalle->totalExistencias();
?>
<?= $this->parcial('tienda/_layout/encabezado', [
    'titulo' => $producto->nombre,
    'clienteNombre' => $clienteNombre,
    'cantidadCarrito' => $cantidadCarrito,
]) ?>

<div class="container">
    <div class="contenedor-producto">

        <?= $this->parcial('tienda/_layout/alerta', ['mensaje' => $mensaje]) ?>

        <div class="row g-4">

            <!-- FOTOGRAFÍAS -->
            <div class="col-lg-6">
                <?php if (count($detalle->imagenes) > 0): ?>
                    <div id="carruselDetalle" class="carousel slide carrusel-detalle"
                         data-bs-ride="carousel" data-bs-interval="3000">

                        <div class="carousel-inner">
                            <?php foreach ($detalle->imagenes as $indice => $foto): ?>
                                <div class="carousel-item <?= $indice === 0 ? 'active' : '' ?>">
                                    <img src="<?= e($foto->ruta) ?>" class="imagen-producto" alt="<?= e($producto->nombre) ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (count($detalle->imagenes) > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carruselDetalle" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                                <span class="visually-hidden">Anterior</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carruselDetalle" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                                <span class="visually-hidden">Siguiente</span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="imagen-producto d-flex align-items-center justify-content-center">
                        <i class="bi bi-image fs-1 text-secondary"></i>
                    </div>
                <?php endif; ?>
            </div>

            <!-- INFORMACIÓN DEL PRODUCTO -->
            <div class="col-lg-6">

                <div class="text-end">
                    <a href="index.php" class="btn-volver-tienda">
                        <i class="bi bi-arrow-left"></i> Volver a la tienda
                    </a>
                </div>

                <span class="referencia">Referencia: <?= e($producto->referencia) ?></span>

                <h1 class="nombre-producto mt-2"><?= e($producto->nombre) ?></h1>

                <p class="text-muted">
                    <?= e($producto->categoria) ?> · <?= e($producto->genero->etiqueta()) ?>
                </p>

                <div class="precio-producto mb-3"><?= precio($producto->precioVenta) ?></div>

                <hr>

                <h6 class="titulo-dato">Descripción</h6>
                <p class="text-muted">
                    <?= $producto->descripcion !== ''
                        ? nl2br(e($producto->descripcion))
                        : 'Este producto no tiene una descripción registrada.' ?>
                </p>

                <h6 class="titulo-dato">Selecciona tu talla</h6>

                <?php if ($existencias > 0): ?>
                    <div class="selector">
                        <form method="POST" action="carrito.php">

                            <input type="hidden" name="producto_id" value="<?= $producto->id ?>">

                            <label class="form-label" for="talla">Talla</label>
                            <select class="form-select mb-3" name="talla" id="talla" required>
                                <option value="">Selecciona una talla</option>
                                <?php foreach ($detalle->tallasDisponibles() as $talla): ?>
                                    <option value="<?= e($talla->talla) ?>" data-stock="<?= $talla->cantidadDisponible ?>">
                                        <?= e($talla->talla) ?> (<?= $talla->cantidadDisponible ?> disponibles)
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <h6 class="titulo-dato">Cantidad</h6>
                            <input type="number" class="form-control mb-3" name="cantidad" id="cantidad"
                                   value="1" min="1" max="1" required>

                            <p class="text-success small" id="mensaje-stock">
                                <i class="bi bi-check-circle"></i>
                                <?= $existencias ?> unidades disponibles en total.
                            </p>

                            <button type="submit" name="agregar" value="1" class="btn btn-carrito mt-3">
                                <i class="bi bi-cart-plus"></i> Agregar al carrito
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <p class="text-danger fw-bold">
                        <i class="bi bi-x-circle"></i> Producto agotado.
                    </p>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?= $this->parcial('tienda/_layout/pie', ['scripts' => ['tienda/producto.js']]) ?>
