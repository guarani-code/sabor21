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
</head>

<body>

    <div class="dashboard">

        <aside class="sidebar">

            <div class="logo">
                <span class="logo-icon">🍔</span>
                <div>
                    <h2>Sabor <span>21</span></h2>
                    <small>Restaurante</small>
                </div>
            </div>

            <nav class="menu">
                <a href="#" class="active">⌂ Dashboard</a>
                <a href="#">🛒 Pedidos</a>
                <a href="#">🍔 Productos</a>
                <a href="#">▤ Categorías</a>
                <a href="#">♙ Clientes</a>
                <a href="#">▥ Reportes</a>
                <a href="#">⚙ Configuración</a>
            </nav>

            <div class="sidebar-footer">
                <div class="avatar">A</div>
                <div>
                    <strong>Administrador</strong>
                    <small>Panel de control</small>
                </div>
            </div>

        </aside>

        <main class="main-content">

            <header class="topbar">
                <h2>Dashboard</h2>

                <div class="topbar-right">
                    <span>🔔</span>
                    <div class="user-avatar">A</div>
                </div>
            </header>

            <section class="welcome">
                <div>
                    <h1>¡Hola, Administrador! 👋</h1>
                    <p>Resumen general de Sabor 21</p>
                </div>
            </section>

            <section class="statistics">

                <article class="stat-card red">
                    <div class="stat-icon">🛒</div>
                    <div>
                        <p>Pedidos hoy</p>
                        <h2>12</h2>
                    </div>
                </article>

                <article class="stat-card green">
                    <div class="stat-icon">💰</div>
                    <div>
                        <p>Ventas hoy</p>
                        <h2>Gs. 360.000</h2>
                    </div>
                </article>

                <article class="stat-card blue">
                    <div class="stat-icon">📦</div>
                    <div>
                        <p>Productos</p>
                        <h2>24</h2>
                    </div>
                </article>

                <article class="stat-card purple">
                    <div class="stat-icon">👥</div>
                    <div>
                        <p>Clientes</p>
                        <h2>87</h2>
                    </div>
                </article>

            </section>

            <section class="content-grid">

                <article class="panel orders-panel">

                    <div class="panel-header">
                        <h2>Pedidos recientes</h2>
                        <a href="#">Ver todos →</a>
                    </div>

                    <div class="orders-list">

                        <div class="order">
                            <div class="order-image">🍔</div>
                            <div class="order-info">
                                <strong>#P-0124</strong>
                                <small>Hamburguesa Clásica ×1</small>
                            </div>
                            <span class="status preparing">En preparación</span>
                            <small class="time">19:42</small>
                        </div>

                        <div class="order">
                            <div class="order-image">🍔</div>
                            <div class="order-info">
                                <strong>#P-0123</strong>
                                <small>Doble Cheeseburger ×1</small>
                            </div>
                            <span class="status ready">Listo</span>
                            <small class="time">19:30</small>
                        </div>

                        <div class="order">
                            <div class="order-image">🍔</div>
                            <div class="order-info">
                                <strong>#P-0122</strong>
                                <small>BBQ Burger ×1</small>
                            </div>
                            <span class="status delivery">En camino</span>
                            <small class="time">19:18</small>
                        </div>

                    </div>

                </article>

                <article class="panel best-panel">

                    <div class="panel-header">
                        <h2>🔥 Más vendidos</h2>
                    </div>

                    <div class="best-list">

                        <div class="best-item">
                            <span class="position first">1</span>
                            <div class="best-image">🍔</div>
                            <div>
                                <strong>Hamburguesa Clásica</strong>
                                <small>28 pedidos</small>
                            </div>
                        </div>

                        <div class="best-item">
                            <span class="position second">2</span>
                            <div class="best-image">🍔</div>
                            <div>
                                <strong>Doble Cheeseburger</strong>
                                <small>17 pedidos</small>
                            </div>
                        </div>

                        <div class="best-item">
                            <span class="position third">3</span>
                            <div class="best-image">🍔</div>
                            <div>
                                <strong>BBQ Burger</strong>
                                <small>12 pedidos</small>
                            </div>
                        </div>

                    </div>

                </article>

            </section>

        </main>

    </div>

</body>
</html>

