<?php 
    require_once "conexion.php";

    try{
        $sql = "SELECT
            p.pro_id AS id,
            p.pro_nombre AS nombre,
            p.pro_descripcion AS ingredientes,
            p.pro_precio AS precio,
            p.pro_img AS img,
            c.cat_nombre AS categoria
        FROM productos p
        INNER JOIN categorias c ON p.cat_id = c.cat_id
        WHERE p.estado = TRUE
        ORDER BY p.pro_id DESC";

        $stmt = $conexion->prepare($sql);
        $stmt->execute();

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (PDOException $e){
        http_response_code(500);
        echo json_encode(["Error:" => "No se pueden obtener los productos"]);
    }