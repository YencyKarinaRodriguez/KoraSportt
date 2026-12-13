<?php

/*
 * =====================================================================
 *  PRUEBAS AUTOMÁTICAS DE KORA SPORT
 *  Ejecutar desde la carpeta del proyecto:   php tests/run.php
 *  (en XAMPP para Windows:  C:\xampp\php\php.exe tests\run.php)
 *
 *  No necesitan MySQL: usan adaptadores en memoria (tests/Dobles).
 * =====================================================================
 */

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/Dobles/MemoriaBD.php';
require __DIR__ . '/Dobles/TransaccionEnMemoria.php';
require __DIR__ . '/Dobles/RepositoriosEnMemoria.php';
require __DIR__ . '/Escenario.php';

ini_set('display_errors', '1');

final class Prueba
{
    private static int $exitosas = 0;
    /** @var string[] */
    private static array $fallidas = [];
    private static string $grupo = '';

    public static function grupo(string $nombre): void
    {
        self::$grupo = $nombre;
        echo PHP_EOL . "== {$nombre}" . PHP_EOL;
    }

    public static function caso(string $nombre, callable $prueba): void
    {
        try {
            $prueba();
            self::$exitosas++;
            echo "  [OK]    {$nombre}" . PHP_EOL;
        } catch (\Throwable $error) {
            self::$fallidas[] = self::$grupo . ' > ' . $nombre . ': ' . $error->getMessage();
            echo "  [FALLA] {$nombre}" . PHP_EOL . '          ' . $error->getMessage() . PHP_EOL;
        }
    }

    public static function resumen(): int
    {
        $total = self::$exitosas + count(self::$fallidas);
        echo PHP_EOL . str_repeat('=', 60) . PHP_EOL;
        echo "Resultado: " . self::$exitosas . " de {$total} pruebas exitosas" . PHP_EOL;

        return count(self::$fallidas) === 0 ? 0 : 1;
    }
}

function afirmar(bool $condicion, string $mensaje = 'La condición no se cumplió'): void
{
    if (!$condicion) {
        throw new \RuntimeException($mensaje);
    }
}

function iguales(mixed $esperado, mixed $real, string $contexto = ''): void
{
    if ($esperado !== $real) {
        throw new \RuntimeException(trim($contexto . ' Se esperaba ' . var_export($esperado, true)
            . ' y se obtuvo ' . var_export($real, true)));
    }
}

/** Verifica que la función lance una excepción con el mensaje indicado. */
function falla(callable $accion, string $mensajeEsperado): void
{
    try {
        $accion();
    } catch (\Throwable $error) {
        iguales($mensajeEsperado, $error->getMessage(), 'Mensaje de error:');
        return;
    }

    throw new \RuntimeException("Se esperaba el error: {$mensajeEsperado}");
}

foreach (glob(__DIR__ . '/casos/*.php') as $archivo) {
    require $archivo;
}

exit(Prueba::resumen());
