<?php
/** @var \KoraSport\Infrastructure\Http\Mensaje|null $mensaje */
?>
<?php if ($mensaje !== null): ?>
    <div class="alert alert-<?= e($mensaje->tipo) ?> alert-dismissible fade show" role="alert">
        <?= e($mensaje->texto) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>
