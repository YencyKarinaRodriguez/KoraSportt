<?php
/**
 * @var \KoraSport\Domain\Model\Pedido $pedido
 * @var string $enlaceWhatsApp
 * @var string|null $clienteNombre
 * @var int $cantidadCarrito
 */
?>
<?= $this->parcial('tienda/_layout/encabezado', [
    'titulo' => 'Pedido confirmado',
    'clienteNombre' => $clienteNombre,
    'cantidadCarrito' => $cantidadCarrito,
]) ?>

<div class="container mb-5">
    <div class="contenedor">

        <div class="text-center py-4">
            <i class="bi bi-check-circle-fill text-success icono-confirmacion"></i>
            <h2 class="fw-bold mt-3">¡Tu pedido fue registrado!</h2>
            <p class="text-muted mt-3">Tu pedido está pendiente de confirmación por parte de KORA SPORT.</p>
            <h4 class="mt-3">Número de pedido: <strong>#<?= $pedido->id ?></strong></h4>
        </div>

        <hr>

        <h5 class="fw-bold mb-3">Resumen de tu pedido</h5>

        <div class="dato"><strong>Cliente:</strong> <?= e($pedido->clienteNombre) ?></div>
        <div class="dato"><strong>Teléfono:</strong> <?= e($pedido->clienteTelefono) ?></div>
        <div class="dato"><strong>Dirección:</strong> <?= e($pedido->direccionEntrega) ?></div>
        <div class="dato"><strong>Ciudad:</strong> <?= e($pedido->ciudadEntrega) ?></div>
        <div class="dato"><strong>Método de pago:</strong> <?= e($pedido->metodoPago) ?></div>

        <h6 class="fw-bold mt-4">Productos:</h6>

        <?php foreach ($pedido->lineas as $linea): ?>
            <div class="dato d-flex justify-content-between gap-3">
                <div>
                    <?= e($linea->nombreProducto) ?><br>
                    <small class="text-muted">Talla: <?= e($linea->talla) ?> · Cantidad: <?= $linea->cantidad ?></small>
                </div>
                <strong><?= precio($linea->subtotal) ?></strong>
            </div>
        <?php endforeach; ?>

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h5 class="fw-bold">Total:</h5>
            <h4 class="fw-bold"><?= precio($pedido->total) ?></h4>
        </div>

        <div class="alert alert-info">
            <?php if ($pedido->esContraentrega()): ?>
                Tu pedido fue registrado con pago contraentrega. La tienda confirmará los detalles de la entrega.
            <?php else: ?>
                Para continuar, envía el resumen por WhatsApp y solicita los datos para realizar tu transferencia.
            <?php endif; ?>
        </div>

        <!-- HU10: enviar el pedido por WhatsApp -->
        <div class="d-grid gap-3">
            <a href="<?= e($enlaceWhatsApp) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-lg">
                <i class="bi bi-whatsapp"></i> Enviar pedido por WhatsApp
            </a>
            <a href="index.php" class="btn btn-kora">Volver a la tienda</a>
        </div>

        <p class="text-muted small text-center mt-3">
            Recuerda pulsar enviar dentro de WhatsApp para que la tienda reciba tu pedido.
        </p>

    </div>
</div>

<?= $this->parcial('tienda/_layout/pie') ?>
