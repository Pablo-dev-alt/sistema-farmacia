<?php
session_start();
include("../../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)");
    $stmt->bind_param("sdi", $nombre, $precio, $stock);

    if ($stmt->execute()) {
        header("Location: index.php");
    } else {
        echo "Error al guardar";
    }
}

?>