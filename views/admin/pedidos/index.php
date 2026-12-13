<?php
/**
 * @var string $seccion
 * @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje
 * @var \KoraSport\Domain\Model\Cliente[] $clientes
 * @var \KoraSport\Domain\Model\ItemInventario[] $productos
 * @var \KoraSport\Domain\Model\Pedido[] $pedidos
 * @var \KoraSport\Domain\Model\EstadoPedido[] $estados
 */
?>
<?= $this->parcial('admin/_layout/encabezado', ['seccion' => $seccion, 'titulo' => 'Pedidos']) ?>

<main class="main-content">

    <?= $this->parcial('admin/_layout/barra_superior', [
        'titulo' => 'Gestión de pedidos',
        'subtitulo' => 'Registra y administra los pedidos de tus clientes',
    ]) ?>

    <div class="container-fluid py-4">

        <?= $this->parcial('admin/_layout/alerta', ['mensaje' => $mensaje]) ?>

        <!-- FORMULARIO DE PEDIDO -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Registrar nuevo pedido</h5>
            </div>

            <div class="card-body">

                <?php if (count($clientes) === 0): ?>

                    <div class="alert alert-warning mb-0">
                        Primero debes registrar al menos un cliente en el módulo de Clientes.
                    </div>

                <?php elseif (count($productos) === 0): ?>

                    <div class="alert alert-warning mb-0">
                        No hay productos con existencias disponibles.
                        Registra productos y sus cantidades en el módulo de Productos.
                    </div>

                <?php else: ?>

                    <form method="POST" action="index.php" id="formPedido">

                        <input type="hidden" name="accion" value="guardar">

                        <div class="mb-4">
                            <label class="form-label" for="cliente_id">Seleccionar cliente</label>
                            <select name="cliente_id" id="cliente_id" class="form-select" required>
                                <option value="">Seleccionar cliente</option>
                                <?php foreach ($clientes as $cliente): ?>
                                    <option value="<?= $cliente->id ?>">
                                        <?= e($cliente->nombre) ?> - <?= e($cliente->telefono) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Productos del pedido</h6>
                            <button type="button" class="btn btn-outline-success btn-sm" id="agregarProducto">
                                <i class="bi bi-plus-circle"></i>
                                Agregar producto
                            </button>
                        </div>

                        <div id="contenedorProductos"></div>

                        <div class="text-end mt-4">
                            <h5>Total del pedido: <span id="totalPedido">$0</span></h5>
                        </div>

                        <hr>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i>
                            Guardar pedido
                        </button>
                    </form>

                    <!-- Plantilla de una fila de producto (la clona assets/js/admin/pedidos.js) -->
                    <template id="plantilla-fila-producto">
                        <div class="row g-2 align-items-end mb-3 fila-producto">
                            <div class="col-md-6">
                                <label class="form-label">Producto y talla</label>
                                <select name="inventario_id[]" class="form-select seleccionar-producto" required>
                                    <option value="">Seleccionar producto y talla</option>
                                    <?php foreach ($productos as $item): ?>
                                        <option value="<?= $item->inventarioId ?>"
                                                data-precio="<?= $item->precioVenta ?>"
                                                data-stock="<?= $item->cantidadDisponible ?>">
                                            <?= e($item->descripcion()) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Cantidad</label>
                                <input type="number" name="cantidad[]" class="form-control cantidad-producto"
                                       min="1" value="1" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Precio unitario</label>
                                <input type="text" class="form-control precio-producto" value="$0" readonly>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Subtotal</label>
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control subtotal-producto" value="$0" readonly>
                                    <button type="button" class="btn btn-outline-danger eliminar-fila" title="Quitar producto">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                <?php endif; ?>

            </div>
        </div>

        <!-- HISTORIAL DE PEDIDOS -->
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pedidos registrados</h5>
                <span class="badge bg-success"><?= count($pedidos) ?> pedidos</span>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>N.º</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Productos</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td>#<?= $pedido->id ?></td>
                                    <td><?= e($pedido->clienteNombre) ?></td>
                                    <td><?= e($pedido->fecha) ?></td>
                                    <td>
                                        <?= $pedido->cantidadProductos ?>
                                        <button class="btn btn-link btn-sm p-0 ms-1" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#detalle<?= $pedido->id ?>">
                                            Ver detalle
                                        </button>
                                    </td>
                                    <td><?= precio($pedido->total) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $pedido->estado->color() ?>">
                                            <?= e($pedido->estado->etiqueta()) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!$pedido->estado->esFinal()): ?>
                                            <form method="POST" action="index.php" class="d-flex gap-2 form-cambiar-estado">
                                                <input type="hidden" name="accion" value="cambiar_estado">
                                                <input type="hidden" name="pedido_id" value="<?= $pedido->id ?>">

                                                <select name="nuevo_estado" class="form-select form-select-sm" required>
                                                    <option value="">Cambiar estado</option>
                                                    <?php foreach ($estados as $estado): ?>
                                                        <option value="<?= $estado->value ?>"><?= e($estado->etiqueta()) ?></option>
                                                    <?php endforeach; ?>
                                                </select>

                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Guardar estado">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted">Pedido finalizado</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- DETALLE DEL PEDIDO (HU03 - criterio 2) -->
                                <tr class="collapse" id="detalle<?= $pedido->id ?>">
                                    <td colspan="7" class="bg-light">
                                        <div class="row small">
                                            <div class="col-md-4">
                                                <strong>Teléfono:</strong> <?= e($pedido->clienteTelefono) ?><br>
                                                <strong>Dirección:</strong> <?= e($pedido->direccionEntrega ?? 'Registrado desde el panel') ?><br>
                                                <strong>Ciudad:</strong> <?= e($pedido->ciudadEntrega ?? '-') ?><br>
                                                <strong>Método de pago:</strong> <?= e($pedido->metodoPago ?? '-') ?>
                                            </div>
                                            <div class="col-md-8">
                                                <?php foreach ($pedido->lineas as $linea): ?>
                                                    <div>
                                                        <?= e($linea->nombreProducto) ?>
                                                        <span class="text-muted">
                                                            | Ref: <?= e($linea->referencia) ?>
                                                            | Talla: <?= e($linea->talla) ?>
                                                            | Cantidad: <?= $linea->cantidad ?>
                                                        </span>
                                                        | <?= precio($linea->subtotal) ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (count($pedidos) === 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Todavía no hay pedidos registrados.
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

<?= $this->parcial('admin/_layout/pie', ['scripts' => ['admin/pedidos.js']]) ?>
