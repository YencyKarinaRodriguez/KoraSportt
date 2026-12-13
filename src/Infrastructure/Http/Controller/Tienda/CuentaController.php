<?php

declare(strict_types=1);

namespace KoraSport\Infrastructure\Http\Controller\Tienda;

use KoraSport\Application\Cliente\IniciarSesionCliente;
use KoraSport\Application\Cliente\RegistrarCuentaCliente;
use KoraSport\Application\Cliente\RegistroClienteComando;
use KoraSport\Application\Tienda\Carrito;
use KoraSport\Domain\Model\PoliticaContrasena;
use KoraSport\Infrastructure\Http\Mensaje;
use KoraSport\Infrastructure\Http\Peticion;
use KoraSport\Infrastructure\Http\View\Vista;
use KoraSport\Infrastructure\Session\SesionTienda;

/** Registro, inicio y cierre de sesión del cliente (HU06). */
final class CuentaController extends ControladorTienda
{
    public function __construct(
        Peticion $peticion,
        Vista $vista,
        SesionTienda $sesion,
        Carrito $carrito,
        private readonly RegistrarCuentaCliente $registrarCuenta,
        private readonly IniciarSesionCliente $iniciarSesion
    ) {
        parent::__construct($peticion, $vista, $sesion, $carrito);
    }

    public function login(): void
    {
        if ($this->sesion->hayClienteAutenticado()) {
            $this->redirigir($this->sesion->tomarDestinoTrasLogin('index.php'));
        }

        $mensaje = $this->peticion->consulta('registro') === 'ok'
            ? Mensaje::exito('¡Tu cuenta fue creada correctamente! Ahora puedes iniciar sesión.')
            : null;

        if ($this->peticion->esPost()) {
            try {
                $cliente = $this->iniciarSesion->ejecutar(
                    $this->peticion->texto('correo'),
                    $this->peticion->texto('password')
                );
                $this->sesion->autenticar($cliente);
                $this->redirigir($this->sesion->tomarDestinoTrasLogin('index.php'));
            } catch (\Throwable $error) {
                $mensaje = Mensaje::error($this->mensajeDeError($error, 'No fue posible iniciar sesión.'));
            }
        }

        $this->mostrar('tienda/login', [
            'mensaje' => $mensaje,
            'correo' => strtolower(trim($this->peticion->texto('correo'))),
        ]);
    }

    public function registro(): void
    {
        $mensaje = null;

        if ($this->peticion->esPost()) {
            try {
                $this->registrarCuenta->ejecutar(new RegistroClienteComando(
                    $this->peticion->texto('nombre'),
                    $this->peticion->texto('telefono'),
                    $this->peticion->texto('direccion'),
                    $this->peticion->texto('correo'),
                    $this->peticion->texto('password'),
                    $this->peticion->texto('confirmar_password')
                ));
                $this->redirigir('login.php?registro=ok');
            } catch (\Throwable $error) {
                $mensaje = Mensaje::error(
                    $this->mensajeDeError($error, 'No fue posible crear la cuenta. Inténtalo nuevamente.')
                );
            }
        }

        $this->mostrar('tienda/registro', [
            'mensaje' => $mensaje,
            'nombre' => trim($this->peticion->texto('nombre')),
            'telefono' => trim($this->peticion->texto('telefono')),
            'direccion' => trim($this->peticion->texto('direccion')),
            'correo' => strtolower(trim($this->peticion->texto('correo'))),
            'longitudMinima' => PoliticaContrasena::LONGITUD_MINIMA,
        ]);
    }

    /** Cierra la sesión del cliente y conserva el carrito. */
    public function cerrarSesion(): never
    {
        $this->sesion->cerrarSesionCliente();
        $this->redirigir('index.php');
    }
}
