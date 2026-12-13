/*
 * Registro (HU06): mostrar/ocultar contraseña y validar sus requisitos en vivo.
 * Las mismas reglas se validan en el servidor (PoliticaContrasena).
 */
(function () {
    const formulario = document.getElementById("formRegistro");
    const password = document.getElementById("password");
    const confirmar = document.getElementById("confirmar_password");
    const longitudMinima = Number(formulario.dataset.longitudMinima || 8);

    // Mostrar u ocultar contraseña
    document.querySelectorAll(".btn-ver-password").forEach(function (boton) {
        boton.addEventListener("click", function () {
            const input = document.getElementById(boton.dataset.objetivo);
            const icono = boton.querySelector("i");
            const mostrar = input.type === "password";

            input.type = mostrar ? "text" : "password";
            icono.classList.toggle("bi-eye", !mostrar);
            icono.classList.toggle("bi-eye-slash", mostrar);
            boton.title = mostrar ? "Ocultar contraseña" : "Mostrar contraseña";
        });
    });

    const requisitos = {
        reqLongitud: (valor) => valor.length >= longitudMinima,
        reqMayuscula: (valor) => /[A-Z]/.test(valor),
        reqMinuscula: (valor) => /[a-z]/.test(valor),
        reqNumero: (valor) => /[0-9]/.test(valor),
        reqEspecial: (valor) => /[^a-zA-Z0-9]/.test(valor)
    };

    function actualizarRequisitos() {
        for (const [id, cumple] of Object.entries(requisitos)) {
            const elemento = document.getElementById(id);
            const cumplido = cumple(password.value);

            elemento.classList.toggle("cumplido", cumplido);
            elemento.querySelector("i").className = cumplido ? "bi bi-check-circle-fill" : "bi bi-x-circle";
        }
    }

    function validarCoincidencia() {
        const mensaje = document.getElementById("mensajeCoincidencia");

        if (confirmar.value === "") {
            mensaje.textContent = "";
            mensaje.className = "text-muted";
        } else if (password.value === confirmar.value) {
            mensaje.textContent = "Las contraseñas coinciden.";
            mensaje.className = "text-success";
        } else {
            mensaje.textContent = "Las contraseñas no coinciden.";
            mensaje.className = "text-danger";
        }
    }

    password.addEventListener("input", function () {
        actualizarRequisitos();
        validarCoincidencia();
    });

    confirmar.addEventListener("input", validarCoincidencia);

    formulario.addEventListener("submit", function (evento) {
        const todosCumplidos = Object.values(requisitos).every((cumple) => cumple(password.value));

        if (!todosCumplidos) {
            evento.preventDefault();
            alert("La contraseña no cumple todos los requisitos.");
            password.focus();
            return;
        }

        if (password.value !== confirmar.value) {
            evento.preventDefault();
            alert("Las contraseñas no coinciden.");
            confirmar.focus();
        }
    });
})();
