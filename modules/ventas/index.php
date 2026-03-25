<?php
session_start();
include("../../config/db.php");

$page_title = 'Punto de Venta - Farmacia';
$current_page = 'ventas';
include("../../templates/nav_header.php");
?>

<div class="ventas-container">
    <header class="page-header">
        <h2>🛒 Punto de Venta</h2>
        <p class="subtitle">Busca productos, arma el carrito y finaliza ventas rápida y seguro.</p>
        <a class="btn btn-outline" href="reporte.php">📊 Ver Reporte del Día</a>
    </header>

    <div class="venta-grid">
        <div class="panel panel-left">
            <input class="search-box" type="text" id="buscar" placeholder="Buscar producto...">

            <div id="lista-productos" class="product-list">
                <!-- Los productos se cargan dinámicamente desde JavaScript -->
            </div>
        </div>

        <div class="panel panel-right">
            <h3>Carrito</h3>
            <ul id="carrito" class="cart-list"></ul>

            <div class="cart-summary">
                <h3>Total: $<span id="total">0.00</span></h3>
                <button class="btn btn-primary btn-full" onclick="finalizarVenta()">Finalizar Venta</button>
            </div>
        </div>
    </div>
</div>

<script src="../../assets/js/ventas.js"></script>

<?php include("../../templates/nav_footer.php"); ?>