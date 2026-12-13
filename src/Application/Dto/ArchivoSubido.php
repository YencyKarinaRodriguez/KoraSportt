<?php

declare(strict_types=1);

namespace KoraSport\Application\Dto;

/** Fotografía recibida desde el formulario, independiente de $_FILES. */
final class ArchivoSubido
{
    public const TIPOS_PERMITIDOS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function __construct(
        public readonly string $rutaTemporal,
        public readonly int $tamanoBytes,
        public readonly ?string $tipoMime,
        public readonly bool $cargaExitosa
    ) {
    }

    public function esTipoPermitido(): bool
    {
        return $this->tipoMime !== null && isset(self::TIPOS_PERMITIDOS[$this->tipoMime]);
    }

    public function extension(): string
    {
        return self::TIPOS_PERMITIDOS[$this->tipoMime] ?? '';
    }
}
