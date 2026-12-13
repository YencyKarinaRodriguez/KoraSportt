<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\View;

/**
 * Motor de plantillas mínimo: las vistas son archivos PHP dentro de /views
 * que solo muestran datos (no consultan la base de datos).
 */
final class Vista
{
    public function __construct(private readonly string $directorio)
    {
    }

    /** @param array<string, mixed> $datos */
    public function mostrar(string $plantilla, array $datos = []): void
    {
        echo $this->renderizar($plantilla, $datos);
    }

    /** Para incluir fragmentos reutilizables (menú, encabezado...) dentro de una vista. */
    public function parcial(string $plantilla, array $datos = []): string
    {
        return $this->renderizar($plantilla, $datos);
    }

    /** @param array<string, mixed> $datos */
    public function renderizar(string $plantilla, array $datos = []): string
    {
        $archivo = $this->directorio . '/' . $plantilla . '.php';

        if (!is_file($archivo)) {
            throw new \RuntimeException("No existe la vista: {$plantilla}");
        }

        extract($datos, EXTR_SKIP);
        ob_start();

        try {
            require $archivo;
        } catch (\Throwable $error) {
            ob_end_clean();
            throw $error;
        }

        return (string) ob_get_clean();
    }
}
