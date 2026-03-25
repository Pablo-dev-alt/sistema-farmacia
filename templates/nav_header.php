<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Sistema Farmacia'; ?></title>
    <?php
    // Rutas de CSS robustas para diferentes entornos (Apache + subcarpeta proyecto)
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-pills"></i> Farmacia</h2>
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></span>
                <span class="user-role">Administrador</span>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-item <?php echo ($current_page ?? '') === 'dashboard' ? 'active' : ''; ?>">
                <a href="../public/dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-item <?php echo ($current_page ?? '') === 'productos' ? 'active' : ''; ?>">
                <a href="../modules/productos/index.php">
                    <i class="fas fa-box"></i>
                    <span>Productos</span>
                </a>
            </li>

            <li class="menu-item <?php echo ($current_page ?? '') === 'ventas' ? 'active' : ''; ?>">
                <a href="../modules/ventas/index.php">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Ventas</span>
                    <span class="badge">Nuevo</span>
                </a>
            </li>

            <li class="menu-item <?php echo ($current_page ?? '') === 'reportes' ? 'active' : ''; ?>">
                <a href="../modules/ventas/reporte.php">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reportes</span>
                </a>
            </li>

            <?php if (isset($_SESSION['user_id'])): ?>
            <li class="menu-item">
                <a href="../public/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="content-wrapper">