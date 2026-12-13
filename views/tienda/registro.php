<?php
/**
 * @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje
 * @var string $nombre
 * @var string $telefono
 * @var string $direccion
 * @var string $correo
 * @var int $longitudMinima
 * @var string|null $clienteNombre
 * @var int $cantidadCarrito
 */
$requisitos = [
    'reqLongitud' => "Mínimo {$longitudMinima} caracteres",
    'reqMayuscula' => 'Una letra mayúscula',
    'reqMinuscula' => 'Una letra minúscula',
    'reqNumero' => 'Un número',
    'reqEspecial' => 'Un carácter especial (@, #, $, etc.)',
];
?>
<?= $this->parcial('tienda/_layout/encabezado', [
    'titulo' => 'Crear cuenta',
    'clienteNombre' => $clienteNombre,
    'cantidadCarrito' => $cantidadCarrito,
]) ?>

<div class="container">
    <div class="card tarjeta-cuenta tarjeta-registro">
        <div class="card-body p-4 p-md-5">

            <h3 class="text-center fw-bold mb-2">Crear una cuenta</h3>
            <p class="text-center text-muted mb-4">Regístrate para comprar en KORA SPORT.</p>

            <?= $this->parcial('tienda/_layout/alerta', ['mensaje' => $mensaje]) ?>

            <form method="POST" action="registro.php" id="formRegistro" data-longitud-minima="<?= $longitudMinima ?>">

                <div class="mb-3">
                    <label class="form-label" for="nombre">Nombre completo</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" maxlength="120" required
                           value="<?= e($nombre) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="telefono">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" class="form-control"
                           maxlength="10" minlength="10" pattern="[0-9]{10}" inputmode="numeric" required
                           value="<?= e($telefono) ?>">
                    <small class="text-muted">Debe contener 10 dígitos.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="direccion">Dirección</label>
                    <input type="text" name="direccion" id="direccion" class="form-control" maxlength="200" required
                           value="<?= e($direccion) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="correo">Correo electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control" maxlength="150" required
                           value="<?= e($correo) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Asignar contraseña</label>
                    <div class="campo-password">
                        <input type="password" name="password" id="password" class="form-control"
                               minlength="<?= $longitudMinima ?>" required>
                        <button type="button" class="btn-ver-password" data-objetivo="password"
                                aria-label="Mostrar contraseña" title="Mostrar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    <div class="requisitos">
                        <div class="fw-bold mb-2">La contraseña debe contener:</div>
                        <?php foreach ($requisitos as $id => $texto): ?>
                            <div class="requisito" id="<?= $id ?>">
                                <i class="bi bi-x-circle"></i> <?= e($texto) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="confirmar_password">Confirmar contraseña</label>
                    <div class="campo-password">
                        <input type="password" name="confirmar_password" id="confirmar_password" class="form-control"
                               minlength="<?= $longitudMinima ?>" required>
                        <button type="button" class="btn-ver-password" data-objetivo="confirmar_password"
                                aria-label="Mostrar confirmación de contraseña" title="Mostrar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <small id="mensajeCoincidencia" class="text-muted"></small>
                </div>

                <button type="submit" class="btn btn-kora w-100 py-2">Crear mi cuenta</button>
            </form>

            <div class="text-center mt-4">
                <span class="text-muted">¿Ya tienes una cuenta?</span>
                <a href="login.php" class="text-success fw-bold text-decoration-none">Inicia sesión</a>
            </div>

        </div>
    </div>
</div>

<?= $this->parcial('tienda/_layout/pie', ['scripts' => ['tienda/registro.js']]) ?>
