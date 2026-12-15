<?php
    session_star();

    require_once __DIR__ . "/../php/conexion.php";

    if($_SERVER[REQUEST_METHOD] !== 'POST'){
        header("Location: ../admin/login.php");
        exit;
    }

    $correo = trim($_POST['correo'] ?? : "");
    $contra = $_POST['contra'] ?? : "";

    if($email === "" || $contra ""){
        header('Location: ../admin/login.php?error=campos');
        exit;
    }

    try{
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
                    ":email" => $email
                ]);

                $usuario = $stmt->fetch();

                if(!$usuario || !$usuario['estado'] || !password_verify($contra, $usuario['contra'])){
                    header('Location: ../admin/login.php?error=credenciales');
                    exit;
                } else {
                    header('Location: ../adminlogin.php');
                    exit;
                }




    }