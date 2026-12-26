const contenedor = document.getElementById("productosGrid");

async function mostrarProductos(){
    try{
        const respuesta = await fetch("php/mostrar_productos.php");

        if(!respuesta.ok){
            throw new error("Error al obtener productos");
        }

        const productos = await respuesta.json();
        if (productos.length === 0) {
            contenedor.textContent = "No hay productos disponibles.";
            return;
        }

        productos.forEach(producto => {
            const tarjeta = document.createElement("article");
            tarjeta.classList.add("producto-card");

            tarjeta.innerHTML = `
                <div class="item-productos">
                    <h3>${producto.nombre}</h3>
                    <img class= "imagen-producto" src="${producto.img}" alt="">
                    <p>${producto.ingredientes}</p>
                    <span class="precio">
                        ${Number(producto.precio).toLocaleString("es-PY")} Gs.
                    </span>
                </div>
            `;

            contenedor.appendChild(tarjeta);
        });

    } catch (error) {
        console.error(error);
        contenedor.textContent = "Error al cargar los productos.";
    }
}

mostrarProductos();