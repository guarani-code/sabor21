<?php 
    require_once "conexion.php";

    try{
        $sql = "SELECT 
                pro_id AS id,
                pro_nombre AS nombre,
                pro_descripcion AS ingredientes,
                pro_precio AS precio,
                pro_img AS img
        FROM productos
        WHERE estado = TRUE
        ORDER BY pro_id DESC";

        $stmt = $conexion->prepare($sql);
        $stmt->execute();

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (PDOException $e){
        http_response_code(500);
        echo json_encode(["Error:" => "No se pueden obtener los productos"]);
    }