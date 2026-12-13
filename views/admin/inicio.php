<?php
/**
 * @var string $seccion
 * @var \KoraSport\Application\Panel\ResumenPanel $resumen
 */
$tarjetas = [
    ['icono' => 'bi-box-seam', 'color' => 'gold', 'texto' => 'Productos activos', 'valor' => number_format($resumen->productosActivos, 0, ',', '.')],
    ['icono' => 'bi-people', 'color' => 'green', 'texto' => 'Clientes registrados', 'valor' => number_format($resumen->clientesRegistrados, 0, ',', '.')],
    ['icono' => 'bi-cart3', 'color' => 'dark', 'texto' => 'Pedidos pendientes', 'valor' => number_format($resumen->pedidosPendientes, 0, ',', '.')],
    ['icono' => 'bi-cash-stack', 'color' => 'gold', 'texto' => 'Ventas acumuladas', 'valor' => precio($resumen->ventasAcumuladas)],
];
?>
<?= $this->parcial('admin/_layout/encabezado', ['seccion' => $seccion, 'titulo' => 'Administración']) ?>

<main class="main-content">

    <?= $this->parcial('admin/_layout/barra_superior', [
        'titulo' => 'Panel de administración',
        'subtitulo' => 'Bienvenid@ a KORA SPORT',
    ]) ?>

    <section class="dashboard">

        <div class="welcome-card">
            <div>
                <span class="welcome-tag">KORA SPORT</span>
                <h2>¡Bienvenid@!</h2>
                <p>Administra tu tienda de calzado y productos deportivos desde un solo lugar.</p>
            </div>
            <i class="bi bi-shop welcome-icon"></i>
        </div>

        <div class="section-heading">
            <div>
                <h4>Resumen general</h4>
                <p>Información actual de tu negocio</p>
            </div>
        </div>

        <div class="stats-grid">
            <?php foreach ($tarjetas as $tarjeta): ?>
                <div class="stat-card">
                    <div class="stat-icon <?= $tarjeta['color'] ?>">
                        <i class="bi <?= $tarjeta['icono'] ?>"></i>
                    </div>
                    <div>
                        <span><?= e($tarjeta['texto']) ?></span>
                        <h3><?= e($tarjeta['valor']) ?></h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="info-card">
            <div class="info-title">
                <i class="bi bi-lightbulb"></i>
                Información del sistema
            </div>
            <p>
                Desde el menú lateral puedes acceder a los módulos
                de productos, clientes, pedidos y ventas.
                Los indicadores se actualizarán a medida que
                registres información en KORA SPORT.
            </p>
        </div>

        <footer class="dashboard-footer">
            KORA SPORT © 2026 - Sistema de administración
        </footer>

    </section>

</main>

<?= $this->parcial('admin/_layout/pie') ?>
