<?php

declare(strict_types=1);

namespace KoraSport\Domain\Model;

/** Utilidades para precios en pesos colombianos (COP, sin decimales). */
final class Precio
{
    /**
     * Convierte un texto como "120.000" en 120000.0.
     * Devuelve null si el texto no es un número entero positivo válido.
     */
    public static function desdeTexto(string $texto): ?float
    {
        $digitos = str_replace('.', '', trim($texto));

        if ($digitos === '' || !ctype_digit($digitos)) {
            return null;
        }

        return (float) $digitos;
    }

    /** 150000 -> "150.000" */
    public static function formatear(float $valor): string
    {
        return number_format($valor, 0, ',', '.');
    }
}
