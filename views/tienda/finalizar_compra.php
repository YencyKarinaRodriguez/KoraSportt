<?php
/**
 * @var \KoraSport\Domain\Model\Cliente $cliente
 * @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje
 * @var float $total
 * @var string $direccion
 * @var string $ciudad
 * @var string $metodoPago
 * @var \KoraSport\Domain\Model\MetodoPago[] $metodosPago
 * @var string|null $clienteNombre
 * @var int $cantidadCarrito
 */
?>
<?= $this->parcial('tienda/_layout/encabezado', [
    'titulo' => 'Finalizar compra',
    'clienteNombre' => $clienteNombre,
    'cantidadCarrito' => $cantidadCarrito,
]) ?>

<div class="container mb-5">
    <div class="contenedor">

        <h2 class="fw-bold mb-4"><i class="bi bi-bag-check"></i> Finalizar compra</h2>

        <?= $this->parcial('tienda/_layout/alerta', ['mensaje' => $mensaje]) ?>

        <h5 class="fw-bold mb-3">Datos del cliente</h5>

        <div class="dato"><strong>Nombre:</strong> <?= e($cliente->nombre) ?></div>
        <div class="dato"><strong>Teléfono:</strong> <?= e($cliente->telefono) ?></div>

        <form method="POST" action="finalizar_compra.php" id="formulario_compra">

            <div class="mb-3">
                <label for="direccion_entrega" class="form-label fw-bold">Dirección de entrega</label>
                <input type="text" class="form-control" id="direccion_entrega" name="direccion_entrega"
                       maxlength="200" value="<?= e($direccion) ?>"
                       placeholder="Escribe la dirección donde recibirás tu pedido" required>
            </div>

            <div class="mb-3">
                <label for="ciudad_entrega" class="form-label fw-bold">Ciudad de entrega</label>
                <input type="text" class="form-control" id="ciudad_entrega" name="ciudad_entrega"
                       maxlength="100" list="ciudades" value="<?= e($ciudad) ?>"
                       placeholder="Ejemplo: Ibagué, Tolima" required>

                <datalist id="ciudades">
                    <option value="Ibagué, Tolima">
                </datalist>

                <small class="text-muted">
                    El pago contraentrega está disponible únicamente en Ibagué.
                    Para otras ciudades, consulta las opciones por WhatsApp.
                </small>
            </div>

            <div class="mb-4">
                <label for="metodo_pago" class="form-label fw-bold">Método de pago</label>
                <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                    <option value="">Selecciona cómo deseas pagar</option>
                    <?php foreach ($metodosPago as $metodo): ?>
                        <option value="<?= e($metodo->value) ?>" <?= $metodoPago === $metodo->value ? 'selected' : '' ?>>
                            <?= e($metodo->etiqueta()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div id="aviso_pago" class="alert alert-info mt-3 d-none">
                    Para otras ciudades, puedes consultar por WhatsApp las opciones de envío y pago.
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Total de tu compra</h5>
                <h4 class="fw-bold mb-0"><?= precio($total) ?></h4>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="confirmar_datos" required>
                <label class="form-check-label" for="confirmar_datos">
                    Confirmo que mis datos y dirección de entrega son correctos.
                </label>
            </div>

            <div class="d-flex flex-column flex-md-row gap-3">
                <a href="carrito.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver al carrito
                </a>
                <button type="submit" name="confirmar" value="1" class="btn btn-kora px-4">
                    Confirmar pedido <i class="bi bi-check-lg"></i>
                </button>
            </div>

        </form>

    </div>
</div>

<?= $this->parcial('tienda/_layout/pie', ['scripts' => ['tienda/finalizar_compra.js']]) ?>
