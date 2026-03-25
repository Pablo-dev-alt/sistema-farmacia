<?php
session_start();
include("../../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data)) {
    echo json_encode(['success' => false, 'message' => 'Carrito vacío']);
    exit;
}

$total = 0;

$conn->query("INSERT INTO ventas (total, usuario_id, fecha) VALUES (0, {$_SESSION['user_id']}, NOW())");
$venta_id = $conn->insert_id;

foreach ($data as $p) {
    $subtotal = $p['precio'] * $p['cantidad'];
    $total += $subtotal;

    $conn->query("INSERT INTO detalle_venta
        (venta_id, producto_id, cantidad, precio)
        VALUES ($venta_id, {$p['id']}, {$p['cantidad']}, {$p['precio']})");

    // Descontar stock
    $conn->query("UPDATE productos
        SET stock = stock - {$p['cantidad']}
        WHERE id = {$p['id']}");
}

$conn->query("UPDATE ventas SET total=$total WHERE id=$venta_id");

echo json_encode(['success' => true, 'venta_id' => $venta_id]);
?>