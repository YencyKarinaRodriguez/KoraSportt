<?php

declare(strict_types=1);

namespace KoraSport\Application\Port;

/** Puerto de salida: dónde vive el carrito (en esta versión, la sesión de PHP). */
interface AlmacenCarrito
{
    /** @return array<int, int> id de inventario => cantidad */
    public function obtener(): array;

    /** @param array<int, int> $items */
    public function guardar(array $items): void;
}
