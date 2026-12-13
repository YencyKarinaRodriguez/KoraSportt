<?php

/*
 * Router del MODO DEMOSTRACIÓN (sin MySQL). Desde la carpeta que contiene a kora_sport:
 *
 *   php -S localhost:8000 kora_sport/tests/e2e/servidor_demo.php
 *
 * y abrir http://localhost:8000/kora_sport/
 * Usa los mismos controladores, casos de uso y vistas, con repositorios en memoria.
 */

declare(strict_types=1);

$ruta = urldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$archivo = realpath($_SERVER['DOCUMENT_ROOT'] . $ruta) ?: '';

if ($archivo !== '' && is_dir($archivo)) {
    $archivo = rtrim($archivo, '/\\') . DIRECTORY_SEPARATOR . 'index.php';
}

// Archivos estáticos (CSS, JS, imágenes): los sirve el servidor de PHP directamente
if ($archivo !== '' && is_file($archivo) && pathinfo($archivo, PATHINFO_EXTENSION) !== 'php') {
    return false;
}

if ($archivo === '' || !is_file($archivo)) {
    http_response_code(404);
    echo 'Página no encontrada';
    return true;
}

require_once __DIR__ . '/prepend.php';
chdir(dirname($archivo));
require $archivo;

return true;
