<?php
/**
 * @var \KoraSport\Application\Dto\DetalleProducto[] $catalogo
 * @var string|null $clienteNombre
 * @var int $cantidadCarrito
 */
?>
<?= $this->parcial('tienda/_layout/encabezado', [
    'titulo' => 'Tienda online',
    'clienteNombre' => $clienteNombre,
    'cantidadCarrito' => $cantidadCarrito,
]) ?>

<!-- PORTADA -->
<section class="portada">
    <div class="container">
        <h1>Encuentra tu estilo con KORA SPORT</h1>
        <p class="mt-3">Descubre nuestros productos y encuentra los tenis ideales para ti.</p>
        <a href="#productos" class="btn btn-warning mt-3 px-4">Ver productos</a>
    </div>
</section>

<!-- CATÁLOGO (HU07) -->
<section class="container py-5" id="productos">

    <div class="mb-4">
        <h2 class="titulo-seccion">Nuestros productos</h2>
        <p class="text-muted">Explora nuestro catálogo y conoce los productos disponibles.</p>
    </div>

    <div class="row g-4">

        <?php foreach ($catalogo as $detalle): ?>
            <?php $producto = $detalle->producto; ?>

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card producto-card shadow-sm">

                    <!-- CARRUSEL DE FOTOGRAFÍAS -->
                    <?php if (count($detalle->imagenes) > 0): ?>
                        <div id="carrusel<?= $producto->id ?>" class="carousel slide carrusel-producto"
                             data-bs-ride="carousel" data-bs-interval="3000">

                            <div class="carousel-inner">
                                <?php foreach ($detalle->imagenes as $indice => $foto): ?>
                                    <div class="carousel-item <?= $indice === 0 ? 'active' : '' ?>">
                                        <img src="<?= e($foto->ruta) ?>" class="producto-imagen"
                                             alt="<?= e($producto->nombre) ?>" loading="lazy">
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if (count($detalle->imagenes) > 1): ?>
                                <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carrusel<?= $producto->id ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                    <span class="visually-hidden">Anterior</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                        data-bs-target="#carrusel<?= $producto->id ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                    <span class="visually-hidden">Siguiente</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="producto-imagen d-flex align-items-center justify-content-center">
                            <i class="bi bi-image fs-1 text-secondary"></i>
                        </div>
                    <?php endif; ?>

                    <!-- INFORMACIÓN DEL PRODUCTO -->
                    <div class="card-body d-flex flex-column">

                        <span class="referencia">Referencia: <?= e($producto->referencia) ?></span>

                        <h5 class="producto-nombre mt-2"><?= e($producto->nombre) ?></h5>

                        <p class="text-muted small mb-2">
                            <?= e($producto->categoria) ?> · <?= e($producto->genero->etiqueta()) ?>
                        </p>

                        <div class="producto-precio mb-2"><?= precio($producto->precioVenta) ?></div>

                        <?php if ($producto->tieneExistencias()): ?>
                            <span class="text-success small mb-3">
                                <i class="bi bi-check-circle"></i> Disponible
                            </span>
                        <?php else: ?>
                            <span class="sin-stock mb-3">
                                <i class="bi bi-x-circle"></i> Agotado
                            </span>
                        <?php endif; ?>

                        <a href="ver.php?id=<?= $producto->id ?>" class="btn btn-ver mt-auto">
                            Ver producto <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>

        <?php if (count($catalogo) === 0): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-box-seam fs-1 text-secondary"></i>
                <h5 class="mt-3">Todavía no hay productos disponibles</h5>
                <p class="text-muted">Próximamente encontrarás nuestros productos aquí.</p>
            </div>
        <?php endif; ?>

    </div>

</section>

<?= $this->parcial('tienda/_layout/pie') ?>
