const buscador = document.getElementById('buscador-producto');

    buscador.addEventListener('input', () =>{
        const texto = buscador.value.toLowerCase();

        console.log(texto.includes("Hamburguesa"));

        const resultado = productos.filter(producto =>{
            return producto.nombre.toLowerCase().include.texto;
        });

        mostrarProductos(resultado);

    })