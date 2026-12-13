<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http;

use KoraSport\Application\Dto\ArchivoSubido;

/**
 * Envoltorio de $_GET, $_POST y $_FILES.
 * Los controladores leen los datos solo a través de esta clase.
 */
final class Peticion
{
    public function esPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /** Texto enviado por POST (o $porDefecto si no viene o no es texto). */
    public function texto(string $clave, string $porDefecto = ''): string
    {
        $valor = $_POST[$clave] ?? $porDefecto;

        return is_scalar($valor) ? (string) $valor : $porDefecto;
    }

    public function entero(string $clave): int
    {
        return (int) $this->texto($clave, '0');
    }

    /** Entero validado estrictamente: "3" -> 3, "3abc" o vacío -> null. */
    public function enteroValido(string $clave): ?int
    {
        $valor = filter_var($_POST[$clave] ?? null, FILTER_VALIDATE_INT);

        return $valor === false ? null : $valor;
    }

    /** @return array<int|string, mixed> */
    public function arreglo(string $clave): array
    {
        $valor = $_POST[$clave] ?? [];

        return is_array($valor) ? $valor : [];
    }

    public function tiene(string $clave): bool
    {
        return isset($_POST[$clave]);
    }

    /** @return array<string, mixed> todos los datos enviados (para volver a llenar formularios) */
    public function datosFormulario(): array
    {
        return $_POST;
    }

    public function consulta(string $clave): ?string
    {
        $valor = $_GET[$clave] ?? null;

        return is_scalar($valor) ? (string) $valor : null;
    }

    public function enteroConsulta(string $clave): int
    {
        return (int) ($this->consulta($clave) ?? 0);
    }

    /**
     * Convierte los archivos de un <input type="file" multiple> en objetos ArchivoSubido.
     * Los campos vacíos (sin archivo) se ignoran.
     *
     * @return ArchivoSubido[]
     */
    public function archivos(string $campo): array
    {
        if (!isset($_FILES[$campo]['name']) || !is_array($_FILES[$campo]['name'])) {
            return [];
        }

        $archivos = [];
        $detector = new \finfo(FILEINFO_MIME_TYPE);

        foreach (array_keys($_FILES[$campo]['name']) as $i) {
            $error = (int) $_FILES[$campo]['error'][$i];

            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $temporal = (string) $_FILES[$campo]['tmp_name'][$i];
            $exitoso = $error === UPLOAD_ERR_OK;

            $archivos[] = new ArchivoSubido(
                $temporal,
                (int) $_FILES[$campo]['size'][$i],
                $exitoso ? ($detector->file($temporal) ?: null) : null,
                $exitoso
            );
        }

        return $archivos;
    }
}
