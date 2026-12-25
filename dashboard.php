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

    <link rel="stylesheet" href="css/dashboard.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-logo">
                <img class="logo-sabor21" src="img/logo.png" alt="Sabor 21">
                <p>ADMINISTRACIÓN</p>
            </div>

            <nav class="sidebar-nav">

                <span class="nav-titulo">PRINCIPAL</span>

                <a href="#" class="nav-link active">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>

                <a href="#" class="nav-link">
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

                <span class="nav-titulo">SISTEMA</span>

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
                        <h1>Dashboard</h1>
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


            <!-- ESTADÍSTICAS -->
            <section class="section-dashboard">

                <div class="section-heading">
                    <div>
                        <h2>Resumen general</h2>
                        <p>Indicadores principales del restaurante.</p>
                    </div>

                    <button class="btn-outline">
                        <i class="fa-regular fa-calendar"></i>
                        Este mes
                    </button>
                </div>


                <div class="stats-grid">

                    <article class="stat-card">

                        <div class="stat-top">
                            <div class="stat-icon red">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <span class="stat-label">PERSONAL</span>
                        </div>

                        <h3><?php echo $total_empleados?></h3>
                        <p>Total de empleados</p>

                    </article>


                    <article class="stat-card">

                        <div class="stat-top">
                            <div class="stat-icon orange">
                                <i class="fa-solid fa-utensils"></i>
                            </div>

                            <span class="stat-label">CATEGORIAS</span>
                        </div>

                        <h3><?php echo $total_categorias?></h3>
                        <p>Productos registrados</p>

                    </article>


                    <article class="stat-card">

                        <div class="stat-top">
                            <div class="stat-icon green">
                                <i class="fa-solid fa-bag-shopping"></i>
                            </div>

                            <span class="stat-label">PEDIDOS</span>
                        </div>

                        <h3><?php echo $total_pedidos?></h3>
                        <p>Pedidos generados</p>

                    </article>

                </div>

            </section>

            <footer class="dashboard-footer">
                <p>© 2026 Sabor 21 · Panel administrativo</p>
                <span>Desarrollado por Guaraní Code</span>
            </footer>

        </main>

    </div>

    <!-- Javascript -->
     <script src="js/tema.js"></script>
</body>
</html>
