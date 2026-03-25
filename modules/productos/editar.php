<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header("Location: index.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : intval($_POST['id']);
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conn->real_escape_string(trim($_POST['nombre']));
    $descripcion = $conn->real_escape_string(trim($_POST['descripcion']));
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $fecha_vencimiento = !empty($_POST['fecha_vencimiento']) ? $conn->real_escape_string($_POST['fecha_vencimiento']) : null;
    $categoria_id = intval($_POST['categoria_id']);

    $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, fecha_vencimiento = ?, categoria_id = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('ssdissi', $nombre, $descripcion, $precio, $stock, $fecha_vencimiento, $categoria_id, $id);
        if ($stmt->execute()) {
            $message = 'Producto actualizado con éxito.';
        } else {
            $message = 'Error al actualizar producto: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = 'Error de consulta: ' . $conn->error;
    }
}

$result = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$result->bind_param('i', $id);
$result->execute();
$data = $result->get_result()->fetch_assoc();
$result->close();

if (!$data) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="../../assets/scss/producto.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h2>✏️ Editar Producto</h2>
            <a href="index.php" class="btn btn-outline">⬅ Volver</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="table-container">
            <form action="editar.php" method="post" class="modal-form" style="background: #fff; padding: 20px; border-radius: 12px;">
                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" required maxlength="150" value="<?= htmlspecialchars($data['nombre']); ?>">

                <label for="descripcion">Descripción</label>
                <textarea name="descripcion" id="descripcion" maxlength="500"><?= htmlspecialchars($data['descripcion']); ?></textarea>

                <label for="precio">Precio</label>
                <input type="number" step="0.01" name="precio" id="precio" required min="0" value="<?= htmlspecialchars($data['precio']); ?>">

                <label for="stock">Stock</label>
                <input type="number" name="stock" id="stock" required min="0" value="<?= htmlspecialchars($data['stock']); ?>">

                <label for="fecha_vencimiento">Fecha de vencimiento</label>
                <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" value="<?= htmlspecialchars($data['fecha_vencimiento']); ?>">

                <label for="categoria_id">Categoría</label>
                <input type="number" name="categoria_id" id="categoria_id" required min="1" value="<?= htmlspecialchars($data['categoria_id']); ?>">

                <div class="modal-actions" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">Actualizar producto</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>