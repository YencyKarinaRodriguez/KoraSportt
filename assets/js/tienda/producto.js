/*
 * Detalle de producto: limita la cantidad a las existencias de la talla elegida (HU02 - criterio 4).
 */
(function () {
    const selectorTalla = document.getElementById("talla");
    const campoCantidad = document.getElementById("cantidad");
    const mensajeStock = document.getElementById("mensaje-stock");

    if (!selectorTalla || !campoCantidad) {
        return;
    }

    selectorTalla.addEventListener("change", function () {
        const opcion = this.options[this.selectedIndex];

        campoCantidad.value = 1;

        if (!opcion.value) {
            campoCantidad.max = 1;
            mensajeStock.textContent = "Selecciona una talla para consultar su disponibilidad.";
            return;
        }

        const stock = parseInt(opcion.dataset.stock, 10);
        campoCantidad.max = stock;
        mensajeStock.innerHTML = '<i class="bi bi-check-circle"></i> Hay ' + stock + " unidades disponibles en esta talla.";
    });

    campoCantidad.addEventListener("change", function () {
        const maximo = parseInt(this.max, 10);
        const cantidad = parseInt(this.value, 10);

        if (isNaN(cantidad) || cantidad < 1) {
            this.value = 1;
        }

        if (cantidad > maximo) {
            this.value = maximo;
            alert("La cantidad supera las existencias disponibles.");
        }
    });
})();
