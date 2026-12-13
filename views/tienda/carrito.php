<?php
/**
 * @var \KoraSport\Application\Tienda\ContenidoCarrito $contenido
 * @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje
 * @var string|null $clienteNombre
 * @var int $cantidadCarrito
 */
?>
<?= $this->parcial('tienda/_layout/encabezado', [
    'titulo' => 'Mi carrito',
    'clienteNombre' => $clienteNombre,
    'cantidadCarrito' => $cantidadCarrito,
]) ?>

<div class="container mb-5">
    <div class="contenedor">

        <h2 class="fw-bold mb-4"><i class="bi bi-cart3"></i> Mi carrito de compras</h2>

        <?= $this->parcial('tienda/_layout/alerta', ['mensaje' => $mensaje]) ?>

        <?php if (!$contenido->estaVacio()): ?>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="columna-talla">Talla</th>
                            <th>Precio</th>
                            <th class="columna-cantidad">Cantidad</th>
                            <th>Subtotal</th>
                            <th class="columna-accion">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contenido->lineas as $linea): ?>
                            <?php
                            $item = $linea->item;
                            $fila = $item->inventarioId;
                            $formulario = 'editar_' . $fila;
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if ($item->imagen !== null): ?>
                                            <img src="<?= e($item->imagen) ?>" class="imagen-carrito" alt="<?= e($item->nombreProducto) ?>">
                                        <?php else: ?>
                                            <div class="imagen-carrito bg-light d-flex align-items-center justify-content-center">
                                                <i class="bi bi-image fs-3"></i>
                                            </div>
                                        <?php endif; ?>

                                        <div>
                                            <strong><?= e($item->nombreProducto) ?></strong>
                                            <div class="text-muted small">Ref: <?= e($item->referencia) ?></div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <select name="nuevo_inventario" class="form-select selector-talla"
                                            data-cantidad="cantidad_<?= $fila ?>" form="<?= $formulario ?>" required>
                                        <?php foreach ($linea->tallasDisponibles as $talla): ?>
                                            <option value="<?= $talla->inventarioId ?>"
                                                    data-stock="<?= $talla->cantidadDisponible ?>"
                                                    <?= $talla->inventarioId === $fila ? 'selected' : '' ?>>
                                                <?= e($talla->talla) ?> (<?= $talla->cantidadDisponible ?> disponibles)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>

                                <td><?= precio($item->precioVenta) ?></td>

                                <td>
                                    <input type="number" id="cantidad_<?= $fila ?>" name="cantidad"
                                           class="form-control campo-cantidad" form="<?= $formulario ?>"
                                           value="<?= $linea->cantidad ?>" min="1"
                                           max="<?= $item->cantidadDisponible ?>" required>
                                </td>

                                <td class="fw-bold"><?= precio($linea->subtotal()) ?></td>

                                <td>
                                    <form method="POST" action="carrito.php" id="<?= $formulario ?>">
                                        <input type="hidden" name="inventario_anterior" value="<?= $fila ?>">
                                        <input type="hidden" name="producto_id" value="<?= $item->productoId ?>">
                                        <button type="submit" name="editar" value="1" class="btn btn-kora btn-sm mb-2">
                                            <i class="bi bi-check-lg"></i> Guardar
                                        </button>
                                    </form>

                                    <form method="POST" action="carrito.php">
                                        <input type="hidden" name="inventario_id" value="<?= $fila ?>">
                                        <button type="submit" name="eliminar" value="1" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4">
                <a href="index.php" class="btn btn-kora">
                    <i class="bi bi-arrow-left"></i> Seguir comprando
                </a>

                <div class="text-md-end">
                    <p class="mb-1">Total de la compra:</p>
                    <div class="total mb-3"><?= precio($contenido->total()) ?></div>
                    <a href="finalizar_compra.php" class="btn btn-kora px-4">
                        Continuar con la compra <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

        <?php else: ?>

            <div class="text-center py-5">
                <i class="bi bi-cart-x fs-1 text-secondary"></i>
                <h4 class="mt-3">Tu carrito está vacío</h4>
                <p class="text-muted">Todavía no has agregado productos a tu carrito.</p>
                <a href="index.php" class="btn btn-kora px-4">Explorar productos</a>
            </div>

        <?php endif; ?>

    </div>
</div>

<?= $this->parcial('tienda/_layout/pie', ['scripts' => ['tienda/carrito.js']]) ?>
