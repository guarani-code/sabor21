<?php

require_once __DIR__ . "/conexion.php";

function Contador($conexion) {

    if ($_SERVER['REQUEST_METHOD'] !== "GET") {
        header("Location: ../admin/login.php");
        exit;
    }

    $sql = "SELECT
        (SELECT COUNT(*) FROM productos) AS total_productos,
        (SELECT COUNT(*) FROM categorias) AS total_categorias,
        (SELECT COUNT(*) FROM productos WHERE estado = TRUE) AS productos_activos";

    $stmt = $conexion->query($sql);

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    return $resultado;
}