<?php

/** Panel: historial de ventas (HU05). */

declare(strict_types=1);

$app = require __DIR__ . '/../bootstrap.php';
$app->ventasAdmin()->index();
