<?php

/** Panel: pedidos y cambio de estado (HU03, HU04, HU05). */

declare(strict_types=1);

$app = require __DIR__ . '/../bootstrap.php';
$app->pedidosAdmin()->index();
