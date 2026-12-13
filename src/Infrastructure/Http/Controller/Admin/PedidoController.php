<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Admin;

use KoraSport\Application\Pedido\CambiarEstadoPedido;
use KoraSport\Application\Pedido\ConsultarPedidos;
use KoraSport\Application\Pedido\LineaSolicitada;
use KoraSport\Application\Pedido\RegistrarPedido;
use KoraSport\Domain\Model\EstadoPedido;
use KoraSport\Infrastructure\Http\Controller\Controlador;
use KoraSport\Infrastructure\Http\Mensaje;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;

/** Módulo "Pedidos" del panel (HU03, HU04, HU05). */
final class PedidoController extends Controlador
{
    private const MENSAJES = [
        'registrado' => 'Pedido registrado correctamente. El inventario ha sido actualizado.',
        'estado_actualizado' => 'Estado actualizado correctamente.',
        'entregado' => 'Pedido entregado y venta registrada automáticamente.',
        'cancelado' => 'Pedido cancelado. Las cantidades fueron devueltas al inventario.',
    ];

    public function __construct(
        Peticion $peticion,
        Vista $vista,
        private readonly ConsultarPedidos $consultar,
        private readonly RegistrarPedido $registrar,
        private readonly CambiarEstadoPedido $cambiarEstado
    ) {
        parent::__construct($peticion, $vista);
    }

    public function index(): void
    {
        $clave = $this->peticion->consulta('mensaje');
        $mensaje = isset(self::MENSAJES[$clave]) ? Mensaje::exito(self::MENSAJES[$clave]) : null;

        if ($this->peticion->esPost()) {
            $mensaje = match ($this->peticion->texto('accion')) {
                'cambiar_estado' => $this->cambiarEstado(),
                'guardar' => $this->registrarPedido(),
                default => $mensaje,
            };
        }

        $this->vista->mostrar('admin/pedidos/index', [
            'seccion' => 'pedidos',
            'mensaje' => $mensaje,
            'clientes' => $this->consultar->clientes(),
            'productos' => $this->consultar->productosConExistencias(),
            'pedidos' => $this->consultar->listar(),
            'estados' => EstadoPedido::cases(),
        ]);
    }

    private function cambiarEstado(): Mensaje
    {
        try {
            $estado = $this->cambiarEstado->ejecutar(
                $this->peticion->entero('pedido_id'),
                $this->peticion->texto('nuevo_estado')
            );

            $this->redirigir('index.php?mensaje=' . match ($estado) {
                EstadoPedido::ENTREGADO => 'entregado',
                EstadoPedido::CANCELADO => 'cancelado',
                default => 'estado_actualizado',
            });
        } catch (\Throwable $error) {
            return Mensaje::error($this->mensajeDeError(
                $error,
                'No fue posible actualizar el pedido. Verifica la operación e inténtalo nuevamente.'
            ));
        }
    }

    private function registrarPedido(): Mensaje
    {
        try {
            $this->registrar->ejecutar($this->peticion->entero('cliente_id'), $this->lineasDelFormulario());
            $this->redirigir('index.php?mensaje=registrado');
        } catch (\Throwable $error) {
            return Mensaje::error($this->mensajeDeError(
                $error,
                'Ocurrió un error al guardar el pedido. Verifica los datos e inténtalo nuevamente.'
            ));
        }
    }

    /** @return LineaSolicitada[] (vacío si el formulario llegó incompleto) */
    private function lineasDelFormulario(): array
    {
        $inventarios = $this->peticion->arreglo('inventario_id');
        $cantidades = $this->peticion->arreglo('cantidad');

        if (count($inventarios) !== count($cantidades)) {
            return [];
        }

        $lineas = [];
        foreach ($inventarios as $i => $inventarioId) {
            $lineas[] = new LineaSolicitada((int) $inventarioId, (int) ($cantidades[$i] ?? 0));
        }

        return $lineas;
    }
}
