const buscador = document.getElementById('buscador-producto');
const btnBuscar = document.getElementById("btnBuscar");

    btnBuscar.addEventListener('click', () =>{
        const texto = buscador.value.toLowerCase();

        console.log(texto.includes("Hamburguesa"));

        const resultado = productos.filter(producto =>{
            return producto.nombre.toLowerCase().includes(texto);
        });

        mostrarProductos(resultado);

    })