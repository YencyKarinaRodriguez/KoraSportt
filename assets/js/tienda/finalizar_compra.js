/*
 * HU09 - criterio 5: el pago contraentrega solo se habilita si la ciudad es Ibagué.
 * La misma regla se valida en el servidor (CiudadEntrega::esIbague).
 */
(function () {
    const ciudad = document.getElementById("ciudad_entrega");
    const metodo = document.getElementById("metodo_pago");
    const aviso = document.getElementById("aviso_pago");
    const NOMBRES_IBAGUE = ["ibague", "ibague tolima"];

    function normalizar(texto) {
        return texto.trim().toLowerCase()
            .normalize("NFD").replace(/[̀-ͯ]/g, "")   // quita tildes
            .replace(/[^a-z0-9ñ]+/g, " ")                        // comas y guiones = espacio
            .trim();
    }

    function actualizarAvisoPago() {
        const esIbague = NOMBRES_IBAGUE.includes(normalizar(ciudad.value));
        const opcionContraentrega = metodo.querySelector('option[value="Contraentrega"]');

        opcionContraentrega.disabled = !esIbague;

        if (!esIbague && metodo.value === "Contraentrega") {
            metodo.value = "";
        }

        aviso.classList.toggle("d-none", esIbague);
    }

    ciudad.addEventListener("input", actualizarAvisoPago);
    metodo.addEventListener("change", actualizarAvisoPago);
    actualizarAvisoPago();
})();
