<?php
/**
 * @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje
 * @var string $correo
 * @var string|null $clienteNombre
 * @var int $cantidadCarrito
 */
?>
<?= $this->parcial('tienda/_layout/encabezado', [
    'titulo' => 'Iniciar sesión',
    'clienteNombre' => $clienteNombre,
    'cantidadCarrito' => $cantidadCarrito,
]) ?>

<div class="container">
    <div class="card tarjeta-cuenta tarjeta-login">
        <div class="card-body p-4 p-md-5">

            <h3 class="text-center fw-bold mb-2">Bienvenido</h3>
            <p class="text-center text-muted mb-4">Inicia sesión para continuar comprando.</p>

            <?= $this->parcial('tienda/_layout/alerta', ['mensaje' => $mensaje]) ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label class="form-label" for="correo">Correo electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control" maxlength="150" required
                           value="<?= e($correo) ?>">
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password">Contraseña</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-kora w-100 py-2">Iniciar sesión</button>
            </form>

            <div class="text-center mt-4">
                <span class="text-muted">¿Aún no tienes cuenta?</span>
                <a href="registro.php" class="text-success fw-bold text-decoration-none">Regístrate</a>
            </div>

        </div>
    </div>
</div>

<?= $this->parcial('tienda/_layout/pie') ?>
