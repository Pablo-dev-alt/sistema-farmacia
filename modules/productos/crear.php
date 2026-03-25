<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Producto</title>
    <?php
    $css_path = '/assets/css/style.css';
    if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $css_path)) {
        $css_path = '/sistemaFarmacia/assets/css/style.css';
    }
    ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($css_path); ?>">
</head>
<body>

<div class="login-container">
    <h2>➕ Nuevo Producto</h2>

    <form action="guardar.php" method="POST">
        <input type="text" name="nombre" placeholder="Nombre del producto" required>
        <input type="number" step="0.01" name="precio" placeholder="Precio" required>
        <input type="number" name="stock" placeholder="Stock" required>

        <button type="submit">Guardar</button>
    </form>

    <a href="index.php">⬅ Volver</a>
</div>

</body>
</html>
