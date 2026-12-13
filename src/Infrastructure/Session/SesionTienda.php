<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Session;

use KoraSport\Application\Port\AlmacenCarrito;
use KoraSport\Domain\Model\Cliente;

/**
 * Adaptador sobre $_SESSION para la tienda: cliente autenticado, carrito
 * y mensajes de una sola vez ("flash").
 * Se conservan los mismos nombres de claves de la versión anterior.
 */
final class SesionTienda implements AlmacenCarrito
{
    private const CLIENTE_ID = 'cliente_id';
    private const CLIENTE_NOMBRE = 'cliente_nombre';
    private const CLIENTE_CORREO = 'cliente_correo';
    private const CARRITO = 'carrito';
    private const MENSAJE = 'mensaje_carrito';
    private const DESTINO_LOGIN = 'volver_despues_login';
    private const PEDIDO_CONFIRMADO = 'pedido_confirmado';

    public function iniciar(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION[self::CARRITO]) || !is_array($_SESSION[self::CARRITO])) {
            $_SESSION[self::CARRITO] = [];
        }
    }

    // --- Cliente ---------------------------------------------------------

    public function clienteId(): ?int
    {
        return isset($_SESSION[self::CLIENTE_ID]) ? (int) $_SESSION[self::CLIENTE_ID] : null;
    }

    public function clienteNombre(): ?string
    {
        return $_SESSION[self::CLIENTE_NOMBRE] ?? null;
    }

    public function hayClienteAutenticado(): bool
    {
        return $this->clienteId() !== null;
    }

    public function autenticar(Cliente $cliente): void
    {
        session_regenerate_id(true);
        $_SESSION[self::CLIENTE_ID] = (int) $cliente->id;
        $_SESSION[self::CLIENTE_NOMBRE] = $cliente->nombre;
        $_SESSION[self::CLIENTE_CORREO] = $cliente->correo;
    }

    /** Cierra la sesión del cliente pero conserva su carrito. */
    public function cerrarSesionCliente(): void
    {
        unset($_SESSION[self::CLIENTE_ID], $_SESSION[self::CLIENTE_NOMBRE], $_SESSION[self::CLIENTE_CORREO]);
        session_regenerate_id(true);
    }

    public function recordarDestinoTrasLogin(string $pagina): void
    {
        $_SESSION[self::DESTINO_LOGIN] = $pagina;
    }

    public function tomarDestinoTrasLogin(string $porDefecto): string
    {
        $destino = $_SESSION[self::DESTINO_LOGIN] ?? $porDefecto;
        unset($_SESSION[self::DESTINO_LOGIN]);

        return $destino;
    }

    // --- Carrito (puerto AlmacenCarrito) ------------------------------------

    public function obtener(): array
    {
        return $_SESSION[self::CARRITO] ?? [];
    }

    public function guardar(array $items): void
    {
        $_SESSION[self::CARRITO] = $items;
    }

    // --- Pedido recién confirmado -------------------------------------------

    public function recordarPedidoConfirmado(int $pedidoId): void
    {
        $_SESSION[self::PEDIDO_CONFIRMADO] = $pedidoId;
    }

    public function pedidoConfirmado(): ?int
    {
        return isset($_SESSION[self::PEDIDO_CONFIRMADO]) ? (int) $_SESSION[self::PEDIDO_CONFIRMADO] : null;
    }

    // --- Mensajes flash -------------------------------------------------

    public function mensaje(string $tipo, string $texto): void
    {
        $_SESSION[self::MENSAJE] = ['tipo' => $tipo, 'texto' => $texto];
    }

    /** @return array{tipo: string, texto: string}|null */
    public function tomarMensaje(): ?array
    {
        $mensaje = $_SESSION[self::MENSAJE] ?? null;
        unset($_SESSION[self::MENSAJE]);

        return $mensaje;
    }
}
