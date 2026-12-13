<?php

/** Tienda: iniciar sesión (HU06). */

declare(strict_types=1);

$app = require __DIR__ . '/../bootstrap.php';
$app->cuenta()->login();
