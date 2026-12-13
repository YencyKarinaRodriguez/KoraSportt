<?php
/**
 * Encabezado común de la tienda: <head> y menú superior.
 *
 * @var string      $titulo
 * @var string|null $clienteNombre   nombre del cliente con sesión iniciada
 * @var int         $cantidadCarrito unidades en el carrito
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | KORA SPORT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/tienda.css') ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand marca" href="index.php">KORA <span>SPORT</span></a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                data-bs-target="#menu" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#productos">Productos</a></li>

                <?php if ($clienteNombre !== null): ?>
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="bi bi-person-circle"></i>
                            Hola, <?= e($clienteNombre) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cerrar_sesion.php">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-person-circle"></i> Iniciar sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="registro.php">
                            <i class="bi bi-person-plus"></i> Registrarse
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="carrito.php">
                        <i class="bi bi-cart3"></i> Carrito
                        <?php if ($cantidadCarrito > 0): ?>
                            <span class="contador-carrito"><?= $cantidadCarrito ?></span>
                        <?php endif; ?>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<main>
