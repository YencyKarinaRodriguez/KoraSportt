<?php

/** Panel: registrar, editar y listar productos (HU01, HU02). */

declare(strict_types=1);

$app = require __DIR__ . '/../bootstrap.php';
$app->productosAdmin()->index();
