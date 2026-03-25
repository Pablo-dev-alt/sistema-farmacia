<?php
include("../../config/db.php");

$productos = $conn->query("SELECT id, nombre, precio FROM productos ORDER BY nombre");
$result = [];

while ($p = $productos->fetch_assoc()) {
    $result[] = $p;
}

header('Content-Type: application/json');
echo json_encode($result);
?>