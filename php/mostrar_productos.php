<?php 
    require_once "conexion.php";

    try{
        $sql = "SELECT pro_id, pro_nombre, pro_descripcion, pro_precio, pro_img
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