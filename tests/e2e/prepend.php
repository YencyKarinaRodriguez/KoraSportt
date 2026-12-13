<?php
// Se carga antes de cada petición del servidor de pruebas (php -d auto_prepend_file=...)
require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/ContenedorEnMemoria.php';
$GLOBALS['KORA_CONTENEDOR'] = KoraSport\Tests\E2E\ContenedorEnMemoria::class;
