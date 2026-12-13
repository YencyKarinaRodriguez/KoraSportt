<?php
/**
 * @var string $seccion
 * @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje
 * @var \KoraSport\Domain\Model\Cliente|null $clienteEdicion
 * @var bool $esEdicion
 * @var \KoraSport\Domain\Model\Cliente[] $clientes
 */
?>
<?= $this->parcial('admin/_layout/encabezado', ['seccion' => $seccion, 'titulo' => 'Clientes']) ?>

<main class="main-content">

    <?= $this->parcial('admin/_layout/barra_superior', [
        'titulo' => 'Gestión de clientes',
        'subtitulo' => 'Administra la información de tus clientes',
    ]) ?>

    <div class="container-fluid py-4">

        <?= $this->parcial('admin/_layout/alerta', ['mensaje' => $mensaje]) ?>

        <!-- FORMULARIO -->
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><?= $esEdicion ? 'Editar cliente' : 'Registrar nuevo cliente' ?></h5>
            </div>

            <div class="card-body">
                <form method="POST" action="index.php">

                    <input type="hidden" name="accion" value="<?= $esEdicion ? 'actualizar' : 'guardar' ?>">
                    <input type="hidden" name="cliente_id" value="<?= e($clienteEdicion?->id) ?>">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="nombre">Nombre completo</label>
                            <input type="text" name="nombre" id="nombre" class="form-control"
                                   placeholder="Nombre del cliente" maxlength="120" required
                                   value="<?= e($clienteEdicion?->nombre) ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="telefono">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control"
                                   placeholder="Ejemplo: 3001234567" maxlength="10" minlength="10"
                                   pattern="[0-9]{10}" inputmode="numeric" required
                                   value="<?= e($clienteEdicion?->telefono) ?>">
                            <small class="text-muted">Debe contener 10 dígitos.</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="direccion">Dirección</label>
                            <input type="text" name="direccion" id="direccion" class="form-control"
                                   placeholder="Dirección del cliente" maxlength="200" required
                                   value="<?= e($clienteEdicion?->direccion) ?>">
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i>
                            <?= $esEdicion ? 'Actualizar cliente' : 'Guardar cliente' ?>
                        </button>

                        <?php if ($esEdicion): ?>
                            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>

                </form>
            </div>
        </div>

        <!-- LISTADO -->
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Clientes registrados</h5>
                <span class="badge bg-success"><?= count($clientes) ?> clientes</span>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Teléfono</th>
                                <th>Dirección</th>
                                <th>Correo</th>
                                <th>Fecha de registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?= $cliente->id ?></td>
                                    <td><?= e($cliente->nombre) ?></td>
                                    <td><?= e($cliente->telefono) ?></td>
                                    <td><?= e($cliente->direccion) ?></td>
                                    <td>
                                        <?php if ($cliente->tieneCuentaEnTienda()): ?>
                                            <?= e($cliente->correo) ?>
                                        <?php else: ?>
                                            <span class="text-muted small">Registrado en el panel</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($cliente->fechaRegistro) ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="index.php?editar=<?= $cliente->id ?>"
                                               class="btn btn-sm btn-outline-primary" title="Editar cliente">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form method="POST" action="index.php"
                                                  data-confirmar="¿Estás seguro de eliminar este cliente?">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="cliente_id" value="<?= $cliente->id ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar cliente">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (count($clientes) === 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Todavía no hay clientes registrados.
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
