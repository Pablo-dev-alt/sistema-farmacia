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

$page_title = 'Dashboard - Farmacia';
$current_page = 'dashboard';
include("../templates/nav_header.php");
?>

<div class="dashboard-container container">
    <header class="page-header">
        <div>
            <h1>Dashboard</h1>
            <p class="subtitle">Resumen rápido del sistema y acceso directo a módulos</p>
        </div>
    </header>

    <section class="cards-grid">
        <article class="stat-card">
            <h2>Productos</h2>
            <p class="stat-value">+<?php echo $productos_count; ?></p>
            <p class="stat-meta">Administre inventario y precios</p>
        </article>

        <article class="stat-card">
            <h2>Proveedores</h2>
            <p class="stat-value">+<?php echo $proveedores_count; ?></p>
            <p class="stat-meta">Vínculos seguros con sus proveedores</p>
        </article>

        <article class="stat-card">
            <h2>Ventas del día</h2>
            <p class="stat-value">$<?php echo number_format($ventas_hoy, 2, ',', '.'); ?></p>
            <p class="stat-meta">Control de caja y facturación</p>
        </article>

        <article class="stat-card">
            <h2>Usuarios activos</h2>
            <p class="stat-value"><?php echo $usuarios_count; ?></p>
            <p class="stat-meta">Monitoreo de accesos y roles</p>
        </article>
    </section>

    <div class="info-box">
        <h3>Consejo del día</h3>
        <p>Centralice sus pedidos de proveedores y mantenga los stock en niveles seguros para evitar rupturas.</p>
    </div>
</div>

<?php include("../templates/nav_footer.php"); ?>

