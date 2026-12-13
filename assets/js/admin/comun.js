/*
 * Comportamiento común del panel administrativo.
 * Cualquier formulario con data-confirmar="texto" pide confirmación antes de enviarse.
 */
document.querySelectorAll("form[data-confirmar]").forEach(function (formulario) {
    formulario.addEventListener("submit", function (evento) {
        if (!confirm(formulario.dataset.confirmar)) {
            evento.preventDefault();
        }
    });
});
