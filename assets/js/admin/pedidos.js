/*
 * Módulo de pedidos: filas dinámicas de productos, cálculo del total
 * y confirmación antes de entregar o cancelar un pedido.
 */
(function () {
    const contenedor = document.getElementById("contenedorProductos");
    const botonAgregar = document.getElementById("agregarProducto");
    const plantilla = document.getElementById("plantilla-fila-producto");

    function formatoPesos(valor) {
        return "$" + Number(valor).toLocaleString("es-CO", { maximumFractionDigits: 0 });
    }

    function opcionSeleccionada(fila) {
        const seleccion = fila.querySelector(".seleccionar-producto");
        return seleccion.options[seleccion.selectedIndex];
    }

    function actualizarTotal() {
        let total = 0;

        document.querySelectorAll(".fila-producto").forEach(function (fila) {
            const precio = Number(opcionSeleccionada(fila)?.dataset.precio || 0);
            const cantidad = Number(fila.querySelector(".cantidad-producto").value || 0);
            total += precio * cantidad;
        });

        document.getElementById("totalPedido").textContent = formatoPesos(total);
    }

    function actualizarFila(fila) {
        const opcion = opcionSeleccionada(fila);
        const cantidad = fila.querySelector(".cantidad-producto");
        const precio = Number(opcion?.dataset.precio || 0);
        const stock = Number(opcion?.dataset.stock || 0);

        // HU02 - criterio 4: no permitir más unidades que las disponibles
        cantidad.max = stock > 0 ? stock : "";

        if (stock > 0 && Number(cantidad.value) > stock) {
            cantidad.value = stock;
        }

        fila.querySelector(".precio-producto").value = formatoPesos(precio);
        fila.querySelector(".subtotal-producto").value = formatoPesos(precio * Number(cantidad.value || 0));

        actualizarTotal();
    }

    function agregarFila() {
        contenedor.appendChild(plantilla.content.cloneNode(true));
        actualizarTotal();
    }

    if (contenedor && botonAgregar && plantilla) {
        botonAgregar.addEventListener("click", agregarFila);

        contenedor.addEventListener("change", function (evento) {
            if (evento.target.classList.contains("seleccionar-producto")) {
                actualizarFila(evento.target.closest(".fila-producto"));
            }
        });

        contenedor.addEventListener("input", function (evento) {
            if (evento.target.classList.contains("cantidad-producto")) {
                actualizarFila(evento.target.closest(".fila-producto"));
            }
        });

        contenedor.addEventListener("click", function (evento) {
            const boton = evento.target.closest(".eliminar-fila");

            if (boton) {
                boton.closest(".fila-producto").remove();
                actualizarTotal();
            }
        });

        agregarFila();
    }

    // Confirmación antes de finalizar o cancelar un pedido
    const confirmaciones = {
        entregado: "¿Confirmas que el pedido fue entregado? Se registrará automáticamente una venta.",
        cancelado: "¿Confirmas la cancelación? Las unidades volverán al inventario."
    };

    document.querySelectorAll(".form-cambiar-estado").forEach(function (formulario) {
        formulario.addEventListener("submit", function (evento) {
            const estado = formulario.querySelector('select[name="nuevo_estado"]').value;
            const pregunta = confirmaciones[estado];

            if (pregunta && !confirm(pregunta)) {
                evento.preventDefault();
            }
        });
    });
})();
