<?php 
require_once "../php/contador_dashboard.php";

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
</head>

<body>

    <div class="dashboard">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="logo">
                <h2>S21<span>.</span></h2>
                <small>ADMINISTRACIÓN</small>
            </div>

            <nav class="menu">
                <a href="#" class="active">▦ Dashboard</a>
                <a href="#productos">▣ Productos</a>
                <a href="#categorias">▤ Categorías</a>

            <a href="logout.php" class="logout">↪ Cerrar sesión</a>

        </aside>


        <!-- CONTENIDO PRINCIPAL -->
        <main class="main-content">

            <header class="topbar">

                <div>
                    <h1>Dashboard</h1>
                    <p>Bienvenido al panel de administración.</p>
                </div>

                <div class="profile">
                    <div class="avatar">A</div>

                    <div>
                        <strong>Administrador</strong>
                        <small>Panel de control</small>
                    </div>
                </div>

            </header>


            <!-- ESTADÍSTICAS -->
            <section class="statistics">

                <article class="stat-card">
                    <div class="stat-icon">🍔</div>
                    <p>Total de productos</p>
                    <h2><?= $total_productos ?></h2>
                    <small>Productos registrados</small>
                </article>

                <article class="stat-card">
                    <div class="stat-icon">📂</div>
                    <p>Categorías</p>
                    <h2><?= $total_categorias ?></h2>
                    <small>Categorías disponibles</small>
                </article>

                <article class="stat-card">
                    <div class="stat-icon">🟢</div>
                    <p>Productos activos</p>
                    <h2><?= $total_activos ?></h2>
                    <small>Disponibles para clientes</small>
                </article>

            </section>


            <!-- PRODUCTOS -->
            <section class="products-section" id="productos">

                <div class="section-header">

                    <div>
                        <h2>Gestión de productos</h2>
                        <p>Administrá los productos de tu restaurante.</p>
                    </div>

                    <button class="btn-primary">
                        + Agregar producto
                    </button>

                </div>


                <!-- FILTROS -->
                <div class="filters">

                    <input
                        type="search"
                        placeholder="Buscar producto..."
                        class="search"
                    >

                    <select>
                        <option value="">Todas las categorías</option>
                        <option>Hamburguesas</option>
                        <option>Pizzas</option>
                        <option>Lomitos y sándwiches</option>
                        <option>Bebidas</option>
                    </select>

                    <select>
                        <option value="">Todos los estados</option>
                        <option>Activo</option>
                        <option>Inactivo</option>
                    </select>

                </div>


                <!-- TABLA -->
                <div class="table-container">

                    <table>

                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>
                                    <div class="product">
                                        <img src="../img/hamburguesas/clasica.png" alt="">
                                        <span>Hamburguesa Clásica</span>
                                    </div>
                                </td>

                                <td>Hamburguesas</td>
                                <td>25.000 Gs.</td>

                                <td>
                                    <span class="badge active">Activo</span>
                                </td>

                                <td class="actions">
                                    <button class="edit">Editar</button>
                                    <button class="delete">Eliminar</button>
                                </td>
                            </tr>


                            <tr>
                                <td>
                                    <div class="product">
                                        <img src="../img/hamburguesas/bbq.png" alt="">
                                        <span>BBQ Burger</span>
                                    </div>
                                </td>

                                <td>Hamburguesas</td>
                                <td>45.000 Gs.</td>

                                <td>
                                    <span class="badge active">Activo</span>
                                </td>

                                <td class="actions">
                                    <button class="edit">Editar</button>
                                    <button class="delete">Eliminar</button>
                                </td>
                            </tr>


                            <tr>
                                <td>
                                    <div class="product">
                                        <img src="../img/hamburguesas/pollo.png" alt="">
                                        <span>Crispy Chicken Burger</span>
                                    </div>
                                </td>

                                <td>Hamburguesas</td>
                                <td>35.000 Gs.</td>

                                <td>
                                    <span class="badge inactive">Inactivo</span>
                                </td>

                                <td class="actions">
                                    <button class="edit">Editar</button>
                                    <button class="delete">Eliminar</button>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <div class="table-footer">
                    <span>Mostrando 3 productos</span>
                    <span>Administración Sabor 21</span>
                </div>

            </section>

        </main>

    </div>

</body>
</html>