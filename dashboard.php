<?php 
require_once __DIR__ . "/php/contador.php";

$datos = Contador($conexion);

$total_productos = $datos['total_productos'];
$total_categorias = $datos['total_categorias'];
$total_activos = $datos['productos_activos'];
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sabor 21</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <main class="dashboard">

        <header class="dashboard-header">
            <div>
                <h1>Dashboard</h1>
                <p>Bienvenido al panel administrativo de Sabor 21</p>
            </div>

            <div class="fecha">
                <i class="fa-regular fa-calendar"></i>
                25 de diciembre de 2026
            </div>
        </header>

        <section class="estadisticas">

            <article class="tarjeta">
                <div class="tarjeta-info">
                    <span>Total de empleados</span>
                    <h2>12</h2>
                    <p>Empleados registrados</p>
                </div>
                <div class="tarjeta-icono azul">
                    <i class="fa-solid fa-users"></i>
                </div>
            </article>

            <article class="tarjeta">
                <div class="tarjeta-info">
                    <span>Total de productos</span>
                    <h2>48</h2>
                    <p>Productos registrados</p>
                </div>
                <div class="tarjeta-icono verde">
                    <i class="fa-solid fa-box"></i>
                </div>
            </article>

            <article class="tarjeta">
                <div class="tarjeta-info">
                    <span>Total de pedidos</span>
                    <h2>156</h2>
                    <p>Pedidos registrados</p>
                </div>
                <div class="tarjeta-icono naranja">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
            </article>

            <article class="tarjeta">
                <div class="tarjeta-info">
                    <span>Total de categorías</span>
                    <h2>8</h2>
                    <p>Categorías disponibles</p>
                </div>
                <div class="tarjeta-icono violeta">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </article>

        </section>

    </main>

</body>
</html>

