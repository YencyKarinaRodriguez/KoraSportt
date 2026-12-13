<?php

/** Tienda: cerrar sesión (conserva el carrito). */

declare(strict_types=1);

$app = require __DIR__ . '/../bootstrap.php';
$app->cuenta()->cerrarSesion();
