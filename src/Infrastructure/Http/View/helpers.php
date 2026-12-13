<?php

declare(strict_types=1);

/*
 * Funciones de ayuda para las vistas (plantillas).
 */

use KoraSport\Domain\Model\Precio;

/** Escapa texto para mostrarlo en HTML de forma segura (evita XSS). */
function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/** 150000 -> "$150.000" */
function precio(float|int|string|null $valor): string
{
    return '$' . Precio::formatear((float) $valor);
}

/**
 * Valor para un campo de precio del formulario: acepta lo escrito por el usuario
 * ("120.000") o el valor guardado (120000.00) y lo muestra como "120.000".
 */
function precio_formulario(float|int|string|null $valor): string
{
    if ($valor === null || $valor === '') {
        return '';
    }

    if (is_string($valor)) {
        $numero = Precio::desdeTexto($valor);
        return $numero === null ? $valor : Precio::formatear($numero);
    }

    return Precio::formatear((float) $valor);
}

/** Ruta absoluta dentro de la aplicación: url('productos/') -> "/kora_sport/productos/" */
function url(string $ruta = ''): string
{
    return rtrim(KORA_BASE_URL, '/') . '/' . ltrim($ruta, '/');
}

/** Ruta a un archivo de /assets con versión para evitar caché vieja. */
function asset(string $ruta): string
{
    return url('assets/' . ltrim($ruta, '/')) . '?v=' . KORA_VERSION;
}
