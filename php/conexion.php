<?php

$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

header("Content-Type: application/json; charset=utf-8");

$faltantes = [];

foreach ([
    'DB_HOST' => $host,
    'DB_PORT' => $port,
    'DB_NAME' => $db,
    'DB_USER' => $user,
    'DB_PASSWORD' => $pass
] as $nombre => $valor) {
    if (!$valor) {
        $faltantes[] = $nombre;
    }
}

if (!empty($faltantes)) {
    http_response_code(500);
    echo json_encode([
        "error" => "Variables faltantes",
        "variables" => $faltantes
    ]);
    exit;
}

try {
    $conexion = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db;sslmode=require",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    echo json_encode([
        "conexion" => "correcta"
    ]);

} catch (PDOException $e) {
    error_log("Error PostgreSQL: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "error" => "No se pudo conectar con PostgreSQL"
    ]);
}








/*<?php

$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

if (!$host || !$port || !$db || !$user || !$pass) {
    throw new RuntimeException(
        "Faltan variables de entorno de la base de datos."
    );
}

$conexion = new PDO(
    "pgsql:host=$host;port=$port;dbname=$db;sslmode=require",
    $user,
    $pass,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);*/
