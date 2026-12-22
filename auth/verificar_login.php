<?php

session_start();

require_once __DIR__ . "../../php/conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/login.php");
    exit;
}

$correo = trim($_POST['correo'] ?? "");
$contra = $_POST['contra'] ?? "";

if ($correo === "" || $contra === "") {
    header('Location: ../admin/login.php?error=campos');
    exit;
}

try {

    $sql = "SELECT 
                id_usu,
                nombre,
                apellido,
                email,
                contrasena,
                id_rol,
                estado
            FROM usuarios
            WHERE email = :email
            LIMIT 1";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ":email" => $correo
    ]);

    $usuario = $stmt->fetch();

    if (
        !$usuario ||
        !$usuario['estado'] ||
        !password_verify($contra, $usuario['contrasena'])
    ) {
        $_SESSION['error_login'] = "Correo o contraseña incorrectos.";
        header('Location: ../admin/login.php?error=credenciales');
        exit;
    }

    session_regenerate_id(true);

    $_SESSION['usuario_id'] = $usuario['id_usu'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
    $_SESSION['usuario_rol'] = $usuario['id_rol'];

    
    header('Location: ../dashboard.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    header('Location: ../admin/login.php?error=servidor');
    exit;
}
