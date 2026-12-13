<?php

declare(strict_types=1);

namespace KoraSport\Application\Tienda;

use KoraSport\Domain\Model\Pedido;
use KoraSport\Domain\Model\Precio;

/** Caso de uso HU10: prepara el enlace de WhatsApp con el resumen del pedido. */
final class MensajeWhatsApp
{
    public function __construct(private readonly string $telefonoTienda)
    {
    }

    public function enlace(Pedido $pedido): string
    {
        return 'https://wa.me/' . $this->telefonoTienda . '?text=' . urlencode($this->texto($pedido));
    }

    public function texto(Pedido $pedido): string
    {
        $texto = "¡Hola KORA SPORT! Quiero confirmar mi pedido.\n\n";
        $texto .= 'PEDIDO #' . $pedido->id . "\n\n";
        $texto .= "DATOS DEL CLIENTE\n";
        $texto .= 'Nombre: ' . $pedido->clienteNombre . "\n";
        $texto .= 'Teléfono: ' . $pedido->clienteTelefono . "\n\n";
        $texto .= "DIRECCIÓN DE ENTREGA\n";
        $texto .= $pedido->direccionEntrega . "\n";
        $texto .= 'Ciudad: ' . $pedido->ciudadEntrega . "\n\n";
        $texto .= "PRODUCTOS\n";

        foreach ($pedido->lineas as $linea) {
            $texto .= '- ' . $linea->nombreProducto
                . ' | Talla: ' . $linea->talla
                . ' | Cantidad: ' . $linea->cantidad
                . ' | Precio: $' . Precio::formatear($linea->precioUnitario)
                . ' | Subtotal: $' . Precio::formatear($linea->subtotal)
                . "\n";
        }

        $texto .= "\nTOTAL: $" . Precio::formatear($pedido->total) . "\n";
        $texto .= 'Método de pago elegido: ' . $pedido->metodoPago . "\n\n";

        $texto .= $pedido->esContraentrega()
            ? "He seleccionado pago contraentrega en Ibagué.\n\n"
            : "Por favor, envíenme los datos para realizar la transferencia y confirmar el pago.\n\n";

        $texto .= 'Quedo pendiente de la confirmación. ¡Gracias!';

        return $texto;
    }
}
