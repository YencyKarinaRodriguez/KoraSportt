<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Persistence\MySql;

use mysqli;

/**
 * Envoltorio de mysqli: abre la conexión una sola vez (cuando se necesita)
 * y ofrece métodos cortos para ejecutar consultas preparadas.
 */
final class BaseDeDatos
{
    public const ERROR_CLAVE_DUPLICADA = 1062;
    public const ERROR_RESTRICCION_FORANEA = 1451;

    private ?mysqli $conexion = null;

    /** @param array{host: string, puerto: int, usuario: string, contrasena: string, base_datos: string} $config */
    public function __construct(private readonly array $config)
    {
    }

    public function conexion(): mysqli
    {
        if ($this->conexion === null) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $this->conexion = new mysqli(
                $this->config['host'],
                $this->config['usuario'],
                $this->config['contrasena'],
                $this->config['base_datos'],
                $this->config['puerto']
            );
            $this->conexion->set_charset('utf8mb4');
        }

        return $this->conexion;
    }

    /**
     * Ejecuta un SELECT y devuelve todas las filas.
     *
     * @param list<int|float|string|null> $parametros
     * @return list<array<string, mixed>>
     */
    public function consultar(string $sql, array $parametros = []): array
    {
        $sentencia = $this->preparar($sql, $parametros);
        $sentencia->execute();
        $filas = $sentencia->get_result()->fetch_all(MYSQLI_ASSOC);
        $sentencia->close();

        return $filas;
    }

    /**
     * @param list<int|float|string|null> $parametros
     * @return array<string, mixed>|null
     */
    public function primero(string $sql, array $parametros = []): ?array
    {
        return $this->consultar($sql, $parametros)[0] ?? null;
    }

    /** @param list<int|float|string|null> $parametros */
    public function escalar(string $sql, array $parametros = []): mixed
    {
        $fila = $this->primero($sql, $parametros);

        return $fila === null ? null : reset($fila);
    }

    /**
     * Ejecuta INSERT/UPDATE/DELETE y devuelve las filas afectadas.
     *
     * @param list<int|float|string|null> $parametros
     */
    public function ejecutar(string $sql, array $parametros = []): int
    {
        $sentencia = $this->preparar($sql, $parametros);
        $sentencia->execute();
        $afectadas = $sentencia->affected_rows;
        $sentencia->close();

        return (int) $afectadas;
    }

    /**
     * Ejecuta un INSERT y devuelve el id generado.
     *
     * @param list<int|float|string|null> $parametros
     */
    public function insertar(string $sql, array $parametros = []): int
    {
        $this->ejecutar($sql, $parametros);

        return (int) $this->conexion()->insert_id;
    }

    /** @param list<int|float|string|null> $parametros */
    private function preparar(string $sql, array $parametros): \mysqli_stmt
    {
        $sentencia = $this->conexion()->prepare($sql);

        if ($parametros !== []) {
            $sentencia->bind_param(self::tipos($parametros), ...$parametros);
        }

        return $sentencia;
    }

    /** Deduce los tipos de bind_param: i = entero, d = decimal, s = texto. */
    private static function tipos(array $parametros): string
    {
        $tipos = '';

        foreach ($parametros as $valor) {
            $tipos .= match (true) {
                is_int($valor) => 'i',
                is_float($valor) => 'd',
                default => 's',
            };
        }

        return $tipos;
    }
}
