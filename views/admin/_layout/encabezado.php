<?php
/**
 * Encabezado y menú lateral del panel administrativo.
 *
 * @var string $seccion     módulo activo: inicio, productos, clientes, pedidos o ventas
 * @var string|null $titulo título de la pestaña del navegador
 */
$menu = [
    'inicio' => ['ruta' => 'index.php', 'icono' => 'bi-grid-1x2-fill', 'texto' => 'Inicio'],
    'productos' => ['ruta' => 'productos/', 'icono' => 'bi-box-seam', 'texto' => 'Productos'],
    'clientes' => ['ruta' => 'clientes/', 'icono' => 'bi-people', 'texto' => 'Clientes'],
    'pedidos' => ['ruta' => 'pedidos/', 'icono' => 'bi-cart3', 'texto' => 'Pedidos'],
    'ventas' => ['ruta' => 'ventas/', 'icono' => 'bi-cash-coin', 'texto' => 'Ventas'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Administración') ?> | KORA SPORT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
<div class="app-layout">

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <img src="<?= asset('img/logo-kora.png') ?>" alt="Logo KORA SPORT" class="logo-panel">
        </div>

        <div class="brand-text">
            <h4>KORA SPORT</h4>
            <small>Panel administrativo</small>
        </div>
    </div>

    <div class="menu-label">MENÚ PRINCIPAL</div>

    <nav class="nav-menu">
        <?php foreach ($menu as $clave => $opcion): ?>
            <a href="<?= e(url($opcion['ruta'])) ?>"
               class="nav-link <?= $seccion === $clave ? 'active' : '' ?>">
                <i class="bi <?= $opcion['icono'] ?>"></i>
                <span><?= $opcion['texto'] ?></span>
            </a>
        <?php endforeach; ?>

        <a href="<?= e(url('tienda/')) ?>" class="nav-link" target="_blank" rel="noopener">
            <i class="bi bi-shop"></i>
            <span>Ver tienda</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <i class="bi bi-shield-check"></i>
        <span>Sistema KORA SPORT</span>
    </div>

</aside>
