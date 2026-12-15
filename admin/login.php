<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador | Sabor 21</title>
    <link rel="stylesheet" href="../css/login.css">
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
                    <label for="usuario">Usuario o correo</label>
                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Ingresá tu usuario"
                        required
                    >
                </div>

                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresá tu contraseña"
                        required
                    >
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

</body>
</html>
