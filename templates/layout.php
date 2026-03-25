<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("../config/db.php");

function getTableCount($conn, $table) {
    $count = 0;
    try {
        $check = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($table) . "'");
        if ($check && $check->num_rows > 0) {
            $row = $conn->query("SELECT COUNT(*) as total FROM " . $conn->real_escape_string($table))->fetch_assoc();
            $count = intval($row['total'] ?? 0);
        }
    } catch (Exception $e) {
        // tabla no existe o error, retornamos 0
        $count = 0;
    }
    return $count;
}

// Consultas para datos reales
$productos_count = getTableCount($conn, 'productos');
$proveedores_count = getTableCount($conn, 'proveedores');
$ventas_hoy = 0;
if ($conn->query("SHOW TABLES LIKE 'ventas'")->num_rows > 0) {
    $ventas_hoy = floatval($conn->query("SELECT SUM(total) as total FROM ventas WHERE DATE(fecha) = CURDATE()")->fetch_assoc()['total'] ?? 0);
}
$usuarios_count = getTableCount($conn, 'usuarios');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Farmacia</title>
    <?php
    $projectSubfolder = '/sistemaFarmacia';
    $candidatePaths = [
        $projectSubfolder . '/assets/css/style.css',
        '/assets/css/style.css'
    ];
    $css_path = $candidatePaths[0];
    foreach ($candidatePaths as $candidate) {
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . $candidate)) {
            $css_path = $candidate;
            break;
        }
    }
    ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($css_path); ?>">
</head>
<body class="dashboard-page">

<div class="dashboard-container container">
    <header class="top-bar">
        <div>
            <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
            <p class="subtitle">Resumen rápido del sistema y acceso directo a módulos</p>
        </div>
        <div class="user-actions">
            <a class="btn btn-primary" href="../modules/productos/index.php">📦 Productos</a>
            <a class="btn btn-primary" href="../modules/ventas/index.php">🛒 Ventas <span class="badge">Nuevo</span></a>
            <a class="btn btn-outline" href="../modules/ventas/reporte.php">📊 Reportes</a>
            <a class="btn btn-outline" href="logout.php">🔒 Cerrar sesión</a>
        </div>
    </header>