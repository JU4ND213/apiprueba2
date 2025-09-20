<?php
$conn = new mysqli("localhost", "root", "", "flutter_store");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
