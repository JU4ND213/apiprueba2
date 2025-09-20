<?php
header("Content-Type: application/json");
require "conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT id, nombre FROM categorias");
    $categorias = [];
    while ($row = $result->fetch_assoc()) {
        $categorias[] = $row;
    }
    echo json_encode($categorias);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    if (empty($nombre)) {
        http_response_code(400);
        echo json_encode(["error" => "Nombre requerido"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO categorias (nombre) VALUES (?)");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
    exit;
}
?>

