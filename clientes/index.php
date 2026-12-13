<?php

/** Panel: gestión de clientes. */

declare(strict_types=1);

$app = require __DIR__ . '/../bootstrap.php';
$app->clientesAdmin()->index();
