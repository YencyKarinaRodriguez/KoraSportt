<?php

/*
 * Punto de arranque común a todas las páginas:
 *  1. Verifica la versión de PHP.
 *  2. Registra el autocargador de clases (equivalente al classpath de Java).
 *  3. Carga la configuración y devuelve el contenedor de dependencias.
 */

declare(strict_types=1);

if (PHP_VERSION_ID < 80100) {
    http_response_code(500);
    exit('KORA SPORT requiere PHP 8.1 o superior. Versión instalada: ' . PHP_VERSION);
}

// Autocarga PSR-4: KoraSport\Domain\Model\Producto -> src/Domain/Model/Producto.php
spl_autoload_register(static function (string $clase): void {
    $prefijo = 'KoraSport\\';

    if (strncmp($clase, $prefijo, strlen($prefijo)) !== 0) {
        return;
    }

    $archivo = __DIR__ . '/src/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';

    if (is_file($archivo)) {
        require $archivo;
    }
});

require_once __DIR__ . '/src/Infrastructure/Http/View/helpers.php';

$config = require __DIR__ . '/config/config.php';

error_reporting(E_ALL);
ini_set('display_errors', $config['app']['depuracion'] ? '1' : '0');
date_default_timezone_set('America/Bogota');

if (!defined('KORA_BASE_URL')) {
    define('KORA_BASE_URL', $config['app']['base_url']);
    define('KORA_VERSION', $config['app']['version']);
}

// Las pruebas de punta a punta pueden indicar otro contenedor (con adaptadores en memoria)
$claseContenedor = $GLOBALS['KORA_CONTENEDOR'] ?? KoraSport\Infrastructure\Contenedor::class;

return new $claseContenedor($config);
