// ABRIR MODAL
function abrirModal(id) {
    const modal = document.getElementById(id);

    if (!modal) {
        console.error("No se encontró el modal:", id);
        return;
    }

    modal.classList.add("show");
    document.body.style.overflow = "hidden";
}

// CERRAR MODAL
function cerrarModal(id) {
    const modal = document.getElementById(id);

    if (!modal) return;

    modal.classList.remove("show");
    document.body.style.overflow = "";
}

// CERRAR AL HACER CLIC FUERA
document.addEventListener("click", function (event) {
    if (event.target.classList.contains("modal-overlay")) {
        cerrarModal(event.target.id);
    }
});

// CERRAR CON LA TECLA ESC
document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        const modalAbierto = document.querySelector(".modal-overlay.show");

        if (modalAbierto) {
            cerrarModal(modalAbierto.id);
        }
    }
});

// MOSTRAR MENSAJE DINÁMICO
function mostrarMensaje(tipo, titulo, mensaje) {
    const modal = document.getElementById("modalMensaje");

    if (!modal) return;

    const icono = modal.querySelector(".modal-icon");
    const encabezado = modal.querySelector("h2");
    const descripcion = modal.querySelector("p");
    const tarjeta = modal.querySelector(".modal");

    tarjeta.classList.remove(
        "modal-error",
        "modal-success",
        "modal-warning",
        "modal-info"
    );

    tarjeta.classList.add(`modal-${tipo}`);

    const iconos = {
        error: "✕",
        success: "✓",
        warning: "!",
        info: "i"
    };

    icono.textContent = iconos[tipo] || "i";
    encabezado.textContent = titulo;
    descripcion.textContent = mensaje;

    abrirModal("modalMensaje");
}

/* Mostrar productos */

function mostrarProductoAgregado(nombreProducto) {

    const mensaje = document.getElementById(
        "mensajeProductoAgregado"
    );

    if (!mensaje) return;

    mensaje.textContent =
        `${nombreProducto} se agregó correctamente a tu carrito.`;

    abrirModal("modalProductoAgregado");
}

