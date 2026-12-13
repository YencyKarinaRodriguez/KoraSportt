<?php
/**
 * @var string $seccion
 * @var int $cantidadVentas
 * @var float $totalVentas
 * @var \KoraSport\Domain\Model\Venta[] $ventas
 */
?>
<?= $this->parcial('admin/_layout/encabezado', ['seccion' => $seccion, 'titulo' => 'Ventas']) ?>

<main class="main-content">

    <?= $this->parcial('admin/_layout/barra_superior', [
        'titulo' => 'Gestión de ventas',
        'subtitulo' => 'Consulta el historial y los ingresos de KORA SPORT',
    ]) ?>

    <div class="container-fluid py-4">

        <!-- RESUMEN DE VENTAS -->
        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Ventas realizadas</p>
                            <h3 class="mb-0"><?= $cantidadVentas ?></h3>
                        </div>
                        <div class="rounded-circle p-3 icono-resumen-venta">
                            <i class="bi bi-receipt fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total acumulado de ventas</p>
                            <h3 class="mb-0"><?= precio($totalVentas) ?></h3>
                        </div>
                        <div class="rounded-circle p-3 icono-resumen-total">
                            <i class="bi bi-cash-stack fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- HISTORIAL DE VENTAS -->
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Historial de ventas</h5>
                    <small class="text-muted">Ventas generadas automáticamente desde los pedidos entregados.</small>
                </div>
                <span class="badge bg-success"><?= $cantidadVentas ?> ventas</span>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>N.º Venta</th>
                                <th>N.º Pedido</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Productos vendidos</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ventas as $venta): ?>
                                <tr>
                                    <td><strong>#<?= $venta->id ?></strong></td>
                                    <td>#<?= $venta->pedidoId ?></td>
                                    <td>
                                        <?= e($venta->clienteNombre) ?><br>
                                        <small class="text-muted"><?= e($venta->clienteTelefono) ?></small>
                                    </td>
                                    <td><?= e($venta->fecha) ?></td>
                                    <td>
                                        <div class="small">
                                            <?php foreach ($venta->detalles as $detalle): ?>
                                                <div class="mb-2">
                                                    <strong><?= e($detalle->nombreProducto) ?></strong><br>
                                                    <span class="text-muted">
                                                        Ref: <?= e($detalle->referencia) ?>
                                                        | Talla: <?= e($detalle->talla) ?>
                                                        | Cantidad: <?= $detalle->cantidad ?>
                                                    </span><br>
                                                    <span><?= precio($detalle->subtotal) ?></span>
                                                </div>
                                            <?php endforeach; ?>

                                            <?php if (count($venta->detalles) === 0): ?>
                                                <span class="text-muted">Sin detalles registrados</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><strong><?= precio($venta->total) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (count($ventas) === 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-receipt text-muted icono-vacio"></i>
                                        <h6 class="mt-3">Todavía no hay ventas registradas</h6>
                                        <p class="text-muted mb-0">
                                            Cuando marques un pedido como entregado,
                                            su venta aparecerá automáticamente aquí.
                                        </p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

</main>

<?= $this->parcial('admin/_layout/pie') ?>
