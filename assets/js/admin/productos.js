/*
 * Formulario de productos: formato de precios, vista previa de fotografías
 * y filas dinámicas de tallas.
 */
(function () {
    const formulario = document.getElementById("formulario-producto");
    const maximoImagenes = Number(formulario.dataset.maximoImagenes || 5);

    // --- Precios: 120000 -> 120.000 mientras se escribe ---
    function formatearPrecio(input) {
        const digitos = input.value.replace(/\D/g, "");
        input.value = digitos.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    document.querySelectorAll(".precio-cop").forEach(function (input) {
        input.addEventListener("input", function () {
            formatearPrecio(this);
        });
    });

    // --- Vista previa de fotografías ---
    document.getElementById("imagenes").addEventListener("change", function () {
        const vista = document.getElementById("vista-previa");
        vista.innerHTML = "";

        const archivos = Array.from(this.files);

        if (archivos.length > maximoImagenes) {
            alert("Puedes seleccionar máximo " + maximoImagenes + " fotografías nuevas.");
            this.value = "";
            return;
        }

        archivos.forEach(function (archivo) {
            const lector = new FileReader();

            lector.onload = function (evento) {
                const columna = document.createElement("div");
                columna.className = "col-6 col-md-3 col-lg-2";

                const imagen = document.createElement("img");
                imagen.src = evento.target.result;
                imagen.className = "img-fluid rounded border miniatura-formulario";

                columna.appendChild(imagen);
                vista.appendChild(columna);
            };

            lector.readAsDataURL(archivo);
        });
    });

    // --- Tallas: agregar y quitar filas ---
    const contenedorTallas = document.getElementById("contenedor-tallas");

    document.getElementById("agregar-talla").addEventListener("click", function () {
        const filaModelo = contenedorTallas.querySelector(".fila-talla");
        const nuevaFila = filaModelo.cloneNode(true);

        nuevaFila.querySelectorAll("input").forEach(function (input) {
            input.value = "";
        });

        contenedorTallas.appendChild(nuevaFila);
    });

    contenedorTallas.addEventListener("click", function (evento) {
        const boton = evento.target.closest(".eliminar-talla");

        if (!boton) {
            return;
        }

        if (contenedorTallas.querySelectorAll(".fila-talla").length > 1) {
            boton.closest(".fila-talla").remove();
        } else {
            alert("Debes conservar al menos una fila de tallas.");
        }
    });
})();
