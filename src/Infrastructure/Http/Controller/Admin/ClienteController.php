<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Admin;

use KoraSport\Application\Cliente\GestionarClientes;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Infrastructure\Http\Controller\Controlador;
use KoraSport\Infrastructure\Http\Mensaje;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;

/** Módulo "Clientes" del panel. */
final class ClienteController extends Controlador
{
    private const MENSAJES = [
        'registrado' => 'Cliente registrado correctamente.',
        'actualizado' => 'Cliente actualizado correctamente.',
        'eliminado' => 'Cliente eliminado correctamente.',
    ];

    public function __construct(
        Peticion $peticion,
        Vista $vista,
        private readonly GestionarClientes $clientes
    ) {
        parent::__construct($peticion, $vista);
    }

    public function index(): void
    {
        $clave = $this->peticion->consulta('mensaje');
        $mensaje = isset(self::MENSAJES[$clave]) ? Mensaje::exito(self::MENSAJES[$clave]) : null;
        $clienteEdicion = null;

        $idEditar = $this->peticion->consulta('editar');
        if ($idEditar !== null) {
            try {
                $clienteEdicion = $this->clientes->buscar((int) $idEditar);
            } catch (\Throwable $error) {
                $mensaje = Mensaje::error($this->mensajeDeError($error, 'El cliente no existe.'));
            }
        }

        if ($this->peticion->esPost()) {
            $accion = $this->peticion->texto('accion');

            if ($accion === 'eliminar') {
                $mensaje = $this->eliminar();
            } elseif ($accion === 'guardar' || $accion === 'actualizar') {
                $mensaje = $this->guardar($accion === 'actualizar');
                // Conservar lo escrito para que el usuario corrija el error
                $clienteEdicion = new Cliente(
                    $this->peticion->entero('cliente_id') ?: null,
                    trim($this->peticion->texto('nombre')),
                    trim($this->peticion->texto('telefono')),
                    trim($this->peticion->texto('direccion'))
                );
            }
        }

        $clientes = $this->clientes->listar();

        $this->vista->mostrar('admin/clientes/index', [
            'seccion' => 'clientes',
            'mensaje' => $mensaje,
            'clienteEdicion' => $clienteEdicion,
            'esEdicion' => $clienteEdicion !== null && $clienteEdicion->id !== null,
            'clientes' => $clientes,
        ]);
    }

    private function eliminar(): Mensaje
    {
        try {
            $this->clientes->eliminar($this->peticion->entero('cliente_id'));
            $this->redirigir('index.php?mensaje=eliminado');
        } catch (\Throwable $error) {
            return Mensaje::error($this->mensajeDeError(
                $error,
                'No se puede eliminar este cliente porque tiene pedidos asociados.'
            ));
        }
    }

    private function guardar(bool $esActualizacion): Mensaje
    {
        $nombre = $this->peticion->texto('nombre');
        $telefono = $this->peticion->texto('telefono');
        $direccion = $this->peticion->texto('direccion');

        try {
            if ($esActualizacion) {
                $this->clientes->actualizar($this->peticion->entero('cliente_id'), $nombre, $telefono, $direccion);
                $this->redirigir('index.php?mensaje=actualizado');
            }

            $this->clientes->registrar($nombre, $telefono, $direccion);
            $this->redirigir('index.php?mensaje=registrado');
        } catch (\Throwable $error) {
            return Mensaje::error($this->mensajeDeError(
                $error,
                'No fue posible guardar el cliente. Verifica los datos e inténtalo nuevamente.'
            ));
        }
    }
}
