<?php
session_start();

$error = $_SESSION['error_login'] ?? null;

unset($_SESSION['error_login']);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador | Sabor 21</title>
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/alertas.css">
    <link rel="stylesheet" href="../css/modales.css">
</head>

<body>

    <main class="login-container">

        <section class="login-card">

            <div class="logo">
                <img class="icon-logo" src="../img/logo.png" alt="">
                <p>Panel de administración</p>
            </div>

            <div class="login-header">
                <h2>¡Bienvenido!</h2>
                <p>Ingresá tus datos para continuar</p>
            </div>

            <form action="../auth/verificar_login.php" method="POST">

                <div class="input-group">
                    <label for="usuario">Correo</label>
                    <input
                        type="text"
                        id="usuario"
                        name="correo"
                        placeholder="Ingresá tu usuario"
                        required>
                </div>

                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="contra"
                        placeholder="Ingresá tu contraseña"
                        required>
                </div>

                <div class="login-options">
                    <label>
                        <input type="checkbox" name="recordar">
                        Recordarme
                    </label>

                    <a href="#">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="btn-login">
                    Iniciar sesión
                    <span>→</span>
                </button>

            </form>

            <div class="login-footer">
                <p>© 2026 Sabor 21. Todos los derechos reservados.</p>
            </div>

        </section>

    </main>

    <!--Modal-->

    <!-- Modal de credenciales incorrectas -->
    <div class="modal-overlay" id="modalLogin">

        <div class="modal modal-error">

            <button
                type="button"
                class="modal-close"
                onclick="cerrarLogin()"
                aria-label="Cerrar modal">
                &times;
            </button>

            <div class="modal-logo">
                <img src="../img/logo.png" alt="Sabor 21">
            </div>

            <div class="modal-icon">
                ✕
            </div>

            <h2>Credenciales incorrectas</h2>

            <p id="mensajeLogin">
                El correo o la contraseña no son válidos.
                Intenta nuevamente.
            </p>

            <div class="modal-actions">

                <button
                    type="button"
                    class="modal-btn"
                    onclick="cerrarModal('modalLogin')">
                    ↻ Intentar de nuevo
                </button>

            </div>

            <div class="modal-decoration"></div>

        </div>

    </div>
    <?php if ($error): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                document.getElementById("mensajeLogin").textContent =
                    <?= json_encode($error) ?>;

                abrirModal("modalLogin");
            });
        </script>
    <?php endif; ?>
    <script src="../js/modales.js"></script>
</body>

</html>
