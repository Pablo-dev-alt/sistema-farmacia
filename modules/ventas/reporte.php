<?php
session_start();
include("../../config/db.php");

// Obtener ventas del día
$ventas_hoy = $conn->query("
    SELECT v.id, v.fecha, v.total, u.nombre as usuario,
           GROUP_CONCAT(CONCAT(p.nombre, ' (', dv.cantidad, ')') SEPARATOR ', ') as productos
    FROM ventas v
    JOIN usuarios u ON v.usuario_id = u.id
    JOIN detalle_venta dv ON v.id = dv.venta_id
    JOIN productos p ON dv.producto_id = p.id
    WHERE DATE(v.fecha) = CURDATE()
    GROUP BY v.id
    ORDER BY v.fecha DESC
");

$total_ventas = $conn->query("SELECT SUM(total) as total FROM ventas WHERE DATE(fecha) = CURDATE()")->fetch_assoc()['total'] ?? 0;

$page_title = 'Reporte de Ventas - Farmacia';
$current_page = 'reportes';
include("../../templates/nav_header.php");
?>

<div class="reporte-container">
    <header class="page-header">
        <h2>📊 Reporte de Ventas del Día</h2>
        <p class="subtitle">Resumen de ventas realizadas hoy</p>
    </header>

    <div class="stat-summary">
        <div class="stat-card">
            <h2>Total Ventas</h2>
            <p class="stat-value">$<?php echo number_format($total_ventas, 2, ',', '.'); ?></p>
        </div>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Venta</th>
                    <th>Fecha</th>
                    <th>Usuario</th>
                    <th>Productos</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while($venta = $ventas_hoy->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $venta['id']; ?></td>
                    <td><?php echo date('H:i', strtotime($venta['fecha'])); ?></td>
                    <td><?php echo htmlspecialchars($venta['usuario']); ?></td>
                    <td><?php echo htmlspecialchars($venta['productos']); ?></td>
                    <td>$<?php echo number_format($venta['total'], 2, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../../templates/nav_footer.php"); ?>