<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Tienda;

use KoraSport\Application\Pedido\ConsultarPedidos;
use KoraSport\Application\Tienda\Carrito;
use KoraSport\Application\Tienda\FinalizarCompra;
use KoraSport\Application\Tienda\MensajeWhatsApp;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Model\MetodoPago;
use KoraSport\Domain\Repository\ClienteRepository;
use KoraSport\Infrastructure\Http\Mensaje;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;
use KoraSport\Infrastructure\Session\SesionTienda;

/** Finalizar compra (HU09) y confirmación con envío por WhatsApp (HU10). */
final class CompraController extends ControladorTienda
{
    public function __construct(
        Peticion $peticion,
        Vista $vista,
        SesionTienda $sesion,
        Carrito $carrito,
        private readonly ClienteRepository $clientes,
        private readonly FinalizarCompra $finalizarCompra,
        private readonly ConsultarPedidos $pedidos,
        private readonly MensajeWhatsApp $whatsApp
    ) {
        parent::__construct($peticion, $vista, $sesion, $carrito);
    }

    public function finalizar(): void
    {
        // HU09 - criterio 1: el cliente debe iniciar sesión
        if (!$this->sesion->hayClienteAutenticado()) {
            $this->sesion->recordarDestinoTrasLogin('finalizar_compra.php');
            $this->redirigir('login.php');
        }

        $clienteId = (int) $this->sesion->clienteId();

        if ($this->peticion->consulta('confirmado') !== null && $this->sesion->pedidoConfirmado() !== null) {
            $this->mostrarConfirmacion($clienteId, (int) $this->sesion->pedidoConfirmado());
            return;
        }

        if ($this->carrito->estaVacio()) {
            $this->redirigir('carrito.php');
        }

        $cliente = $this->clientes->buscarPorId($clienteId);

        if ($cliente === null) {
            $this->sesion->cerrarSesionCliente();
            $this->redirigir('login.php');
        }

        $mensaje = null;

        if ($this->peticion->esPost() && $this->peticion->tiene('confirmar')) {
            $mensaje = $this->confirmarPedido($clienteId);
        }

        $this->mostrarFormulario($cliente, $mensaje);
    }

    private function confirmarPedido(int $clienteId): Mensaje
    {
        try {
            $pedidoId = $this->finalizarCompra->ejecutar(
                $clienteId,
                $this->peticion->texto('direccion_entrega'),
                $this->peticion->texto('ciudad_entrega'),
                $this->peticion->texto('metodo_pago')
            );

            $this->sesion->recordarPedidoConfirmado($pedidoId);
            $this->redirigir('finalizar_compra.php?confirmado=1');
        } catch (\Throwable $error) {
            return Mensaje::error($this->mensajeDeError(
                $error,
                'No fue posible registrar tu pedido. Inténtalo nuevamente.'
            ));
        }
    }

    private function mostrarFormulario(Cliente $cliente, ?Mensaje $mensaje): void
    {
        $total = 0.0;

        try {
            $total = $this->carrito->totalEstimado();
        } catch (\Throwable $error) {
            $mensaje ??= Mensaje::error($this->mensajeDeError($error, 'No fue posible calcular el total.'));
        }

        $this->mostrar('tienda/finalizar_compra', [
            'cliente' => $cliente,
            'mensaje' => $mensaje,
            'total' => $total,
            'direccion' => $this->peticion->esPost()
                ? trim($this->peticion->texto('direccion_entrega'))
                : $cliente->direccion,
            'ciudad' => trim($this->peticion->texto('ciudad_entrega')),
            'metodoPago' => $this->peticion->texto('metodo_pago'),
            'metodosPago' => MetodoPago::cases(),
        ]);
    }

    private function mostrarConfirmacion(int $clienteId, int $pedidoId): void
    {
        $pedido = $this->pedidos->pedidoDeCliente($pedidoId, $clienteId);

        if ($pedido === null) {
            // El pedido no pertenece a este cliente: se trata como si no hubiera confirmación
            if ($this->carrito->estaVacio()) {
                $this->redirigir('carrito.php');
            }
            $this->redirigir('finalizar_compra.php');
        }

        $this->mostrar('tienda/confirmacion', [
            'pedido' => $pedido,
            'enlaceWhatsApp' => $this->whatsApp->enlace($pedido),
        ]);
    }
}
