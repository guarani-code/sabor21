const contenedor = document.getElementById("productosGrid");
const filtroCategoria = document.getElementById("filtroCategoria");

let productos = [];

async function cargarProductos() {
    try {
        const respuesta = await fetch("php/mostrar_productos.php");

        if (!respuesta.ok) {
            throw new Error("Error al obtener productos");
        }

        productos = await respuesta.json();

        mostrarProductos(productos);

    } catch (error) {
        console.error(error);
        contenedor.textContent = "Error al cargar los productos.";
    }
}

function mostrarProductos(lista) {

    contenedor.innerHTML = "";

    if (lista.length === 0) {
        contenedor.textContent = "No hay productos disponibles.";
        return;
    }

    lista.forEach(producto => {
        const tarjeta = document.createElement("article");
        tarjeta.classList.add("producto-card");

        tarjeta.innerHTML = `
            <div class="item-productos">
                <h3>${producto.nombre}</h3>
                <img class="imagen-producto" src="${producto.img}" alt="">
                <p>${producto.ingredientes}</p>
                <span class="precio">
                    ${Number(producto.precio).toLocaleString("es-PY")} Gs.
                </span>
            </div>
        `;

        contenedor.appendChild(tarjeta);
    });
}

filtroCategoria.addEventListener("change", () => {

    const categoriaSeleccionada = filtroCategoria.value;

    const resultado = productos.filter(producto => {

        return categoriaSeleccionada === "Todas" ||
            producto.categoria === categoriaSeleccionada;

    });

    mostrarProductos(resultado);
});

cargarProductos();