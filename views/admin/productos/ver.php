<?php
/**
 * @var string $seccion
 * @var \KoraSport\Application\Dto\DetalleProducto $detalle
 */
$producto = $detalle->producto;
?>
<?= $this->parcial('admin/_layout/encabezado', ['seccion' => $seccion, 'titulo' => $producto->nombre]) ?>

<main class="main-content">

    <?= $this->parcial('admin/_layout/barra_superior', [
        'titulo' => 'Detalle del producto',
        'subtitulo' => 'Información completa del producto registrado',
    ]) ?>

    <section class="dashboard">

        <div class="section-heading d-flex justify-content-between align-items-start">
            <div>
                <h4>Información del producto</h4>
                <p>Consulta las fotografías, características y existencias.</p>
            </div>

            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a productos
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <div class="row g-4">

                    <!-- FOTOGRAFÍAS -->
                    <div class="col-lg-5">
                        <h5 class="mb-3">Fotografías</h5>

                        <?php if (count($detalle->imagenes) > 0): ?>
                            <div class="row g-3">
                                <?php foreach ($detalle->imagenes as $imagen): ?>
                                    <div class="col-6">
                                        <img src="<?= e($imagen->ruta) ?>" alt="<?= e($producto->nombre) ?>"
                                             class="img-fluid rounded border foto-detalle">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted border rounded p-5">
                                <i class="bi bi-image fs-1"></i>
                                <p class="mb-0">Este producto no tiene fotografías.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- INFORMACIÓN GENERAL -->
                    <div class="col-lg-7">
                        <h4 class="mb-3"><?= e($producto->nombre) ?></h4>

                        <table class="table table-bordered align-middle">
                            <tr>
                                <th class="w-40">Referencia</th>
                                <td><?= e($producto->referencia) ?></td>
                            </tr>
                            <tr>
                                <th>Categoría</th>
                                <td><?= e($producto->categoria) ?></td>
                            </tr>
                            <tr>
                                <th>Género</th>
                                <td><?= e($producto->genero->etiqueta()) ?></td>
                            </tr>
                            <tr>
                                <th>Precio de compra</th>
                                <td><?= precio($producto->precioCompra) ?></td>
                            </tr>
                            <tr>
                                <th>Precio de venta</th>
                                <td><?= precio($producto->precioVenta) ?></td>
                            </tr>
                            <tr>
                                <th>Existencias totales</th>
                                <td>
                                    <span class="badge bg-success fs-6">
                                        <?= $detalle->totalExistencias() ?> unidades
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Descripción</th>
                                <td>
                                    <?= $producto->descripcion !== ''
                                        ? nl2br(e($producto->descripcion))
                                        : 'Sin descripción registrada.' ?>
                                </td>
                            </tr>
                        </table>

                        <a href="index.php?editar=<?= $producto->id ?>" class="btn btn-primary mt-2">
                            <i class="bi bi-pencil-square"></i>
                            Editar producto
                        </a>
                    </div>

                </div>

                <hr class="my-4">

                <!-- INVENTARIO POR TALLAS -->
                <h5 class="mb-3">
                    <i class="bi bi-box-seam"></i>
                    Inventario por tallas
                </h5>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Talla</th>
                                <th>Cantidad disponible</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detalle->tallas as $talla): ?>
                                <tr>
                                    <td><?= e($talla->talla) ?></td>
                                    <td><?= $talla->cantidadDisponible ?></td>
                                    <td>
                                        <?php if ($talla->estaDisponible()): ?>
                                            <span class="badge bg-success">Disponible</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Agotado</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (count($detalle->tallas) === 0): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No hay tallas registradas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </section>

</main>

<?= $this->parcial('admin/_layout/pie') ?>
