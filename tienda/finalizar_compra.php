<?php

/** Tienda: finalizar compra y confirmación (HU09, HU10). */

declare(strict_types=1);

$app = require __DIR__ . '/../bootstrap.php';
$app->compra()->finalizar();
