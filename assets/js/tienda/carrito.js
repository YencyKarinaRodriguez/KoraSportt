/*
 * Carrito: al cambiar de talla se ajusta la cantidad máxima a sus existencias.
 */
document.querySelectorAll(".selector-talla").forEach(function (selector) {
    const campoCantidad = document.getElementById(selector.dataset.cantidad);

    function actualizarCantidadMaxima() {
        const stock = parseInt(selector.options[selector.selectedIndex].dataset.stock, 10);
        campoCantidad.max = stock;

        if (parseInt(campoCantidad.value, 10) > stock) {
            campoCantidad.value = stock;
        }

        if (campoCantidad.value === "" || parseInt(campoCantidad.value, 10) < 1) {
            campoCantidad.value = 1;
        }
    }

    selector.addEventListener("change", actualizarCantidadMaxima);

    campoCantidad.addEventListener("input", function () {
        const maximo = parseInt(campoCantidad.max, 10);

        if (parseInt(campoCantidad.value, 10) > maximo) {
            campoCantidad.value = maximo;
        }
    });

    actualizarCantidadMaxima();
});
