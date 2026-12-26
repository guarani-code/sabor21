<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../admin/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/mostrar_productos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-logo">
                <img class="logo-sabor21" src="img/logo.png" alt="Sabor 21">
            </div>

            <nav class="sidebar-nav">

                <span class="nav-titulo">PRINCIPAL</span>

                <a href="dashboard.php" class="nav-link">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>

                <a href="#" class="nav-link active">
                    <i class="fa-solid fa-utensils"></i>
                    <span>Productos</span>
                </a>

                <a href="#" class="nav-link">
                    <i class="fa-solid fa-list"></i>
                    <span>Categorías</span>
                </a>

                <span class="nav-titulo">GESTIÓN</span>

                <a href="#" class="nav-link">
                    <i class="fa-solid fa-users"></i>
                    <span>Empleados</span>
                </a>

            </nav>

            <div class="sidebar-footer">

                <div class="admin-mini">
                    <div class="admin-avatar">A</div>


                    <a href="#" class="logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Cerrar sesión
                    </a>

                </div>

        </aside>


        <!-- CONTENIDO PRINCIPAL -->
        <main class="main-content">

            <!-- HEADER -->
            <header class="topbar">

                <div class="topbar-left">
                    <div>
                        <h1>Productos</h1>
                        <p>Bienvenido al panel administrativo de Sabor 21.</p>
                    </div>
                </div>

                <div class="topbar-right">

                    <button class="theme-toggle" id="themeToggle" aria-label="Cambiar tema">
                        <i class="fa-solid fa-sun"></i>
                    </button>

                    <div class="topbar-profile">
                        <div class="admin-avatar">A</div>

                        <div>
                            <strong>Administrador</strong>
                            <small>Administrador general</small>
                        </div>
                    </div>

                </div>

            </header>

            <!--Contenido-->

            <div class="seccion-buscador">
                <div>
                    <input type="text" name="" id="" placeholder="Buscar producto">
                    <button>Buscar</button>
                </div>
                <div>
                    <h6>Filtrar</h6>
                    <select id="filtroCategoria">
                        <option value="Todas">Todas las categorías</option>
                        <option value="Hamburguesas">Hamburguesas</option>
                        <option value="Pizzas">Pizzas</option>
                        <option value="Lomitos y sándwiches">Lomitos y sándwiches</option>
                        <option value="Bebidas">Bebidas</option>
                        <option value="Papas y acompañamiento">Papas y acompañamientos</option>
                        <option value="Pollos y picadas">Pollos y picadas</option>
                        <option value="Combos">Combos y promociones</option>
                        <option value="Postres">Bebidas</option>
                    </select>
                </div>

            </div>

            <div class="contenedor-productos">
                <div class="mostrar-productos" id="productosGrid">
                    <!-- Mostrar productos -->
                </div>
            </div>

        </main>


        <!--Javascript-->
        <script src="js/tema.js"></script>
        <script src="js/mostrar_productos.js"></script>
</body>

</html>