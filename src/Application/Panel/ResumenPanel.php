<?php

declare(strict_types=1);

namespace KoraSport\Application\Panel;

/** Indicadores que se muestran en la página de inicio del panel. */
final class ResumenPanel
{
    public function __construct(
        public readonly int $productosActivos,
        public readonly int $clientesRegistrados,
        public readonly int $pedidosPendientes,
        public readonly float $ventasAcumuladas
    ) {
    }
}
