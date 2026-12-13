<?php

/** Página de diagnóstico: verifica que PHP se conecta a la base de datos. */

declare(strict_types=1);

$app = require __DIR__ . '/bootstrap.php';

header('Content-Type: text/html; charset=utf-8');

try {
    $productos = (int) $app->bd()->escalar('SELECT COUNT(*) FROM productos');
    echo '¡Conexión exitosa!<br>';
    echo 'La base de datos KORA SPORT está funcionando correctamente. ';
    echo 'Productos registrados: ' . $productos . '<br>';
    echo 'Versión de PHP: ' . PHP_VERSION;
} catch (Throwable $error) {
    http_response_code(500);
    echo '<strong>No fue posible conectarse a la base de datos.</strong><br>';
    echo 'Revisa que MySQL esté iniciado en XAMPP, que importaste database/kora_sport.sql ';
    echo 'y los datos de config/config.php.<br><br>';
    echo 'Detalle técnico: ' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8');
}
