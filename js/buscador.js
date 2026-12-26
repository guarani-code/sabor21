const buscador = document.getElementById('buscador-producto');
const btnBuscar = document.getElementById("btnBuscar");

    btnBuscar.addEventListener('click', () =>{
        const texto = buscador.value.toLowerCase();

        const resultado = productos.filter(producto =>{
            return producto.nombre.toLowerCase().includes(texto);
        });

        mostrarProductos(resultado);

    });

    buscador.addEventListener('input', () =>{
        const texto = buscador.value.toLowerCase();

        if (texto === "") {
            mostrarProductos(productos);
            return;
        }


    })