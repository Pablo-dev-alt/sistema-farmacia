<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}

// Manejo de creación/edición/eliminación por modal POST
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_product'])) {
        $nombre = $conn->real_escape_string(trim($_POST['nombre']));
        $descripcion = $conn->real_escape_string(trim($_POST['descripcion']));
        $precio = floatval($_POST['precio']);
        $stock = intval($_POST['stock']);
        $fecha_vencimiento = !empty($_POST['fecha_vencimiento']) ? $conn->real_escape_string($_POST['fecha_vencimiento']) : null;
        $categoria_id = intval($_POST['categoria_id']);

        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, fecha_vencimiento, categoria_id) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('ssdisi', $nombre, $descripcion, $precio, $stock, $fecha_vencimiento, $categoria_id);
            if ($stmt->execute()) {
                $message = ['type' => 'success', 'text' => 'Producto creado con éxito.'];
            } else {
                $message = ['type' => 'danger', 'text' => 'No se pudo guardar el producto: ' . $stmt->error];
            }
            $stmt->close();
        } else {
            $message = ['type' => 'danger', 'text' => 'Error en la consulta: ' . $conn->error];
        }
    }

    if (isset($_POST['update_product'])) {
        $id = intval($_POST['id']);
        $nombre = $conn->real_escape_string(trim($_POST['nombre']));
        $descripcion = $conn->real_escape_string(trim($_POST['descripcion']));
        $precio = floatval($_POST['precio']);
        $stock = intval($_POST['stock']);
        $fecha_vencimiento = !empty($_POST['fecha_vencimiento']) ? $conn->real_escape_string($_POST['fecha_vencimiento']) : null;
        $categoria_id = intval($_POST['categoria_id']);

        $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, fecha_vencimiento=?, categoria_id=? WHERE id=?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('ssdissi', $nombre, $descripcion, $precio, $stock, $fecha_vencimiento, $categoria_id, $id);
            if ($stmt->execute()) {
                $message = ['type' => 'success', 'text' => 'Producto actualizado con éxito.'];
            } else {
                $message = ['type' => 'danger', 'text' => 'Error al actualizar producto: ' . $stmt->error];
            }
            $stmt->close();
        } else {
            $message = ['type' => 'danger', 'text' => 'Error en la consulta: ' . $conn->error];
        }
    }

    if (isset($_POST['delete_product'])) {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");

        if ($stmt) {
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $message = ['type' => 'success', 'text' => 'Producto eliminado con éxito.'];
            } else {
                $message = ['type' => 'danger', 'text' => 'Error al eliminar producto: ' . $stmt->error];
            }
            $stmt->close();
        } else {
            $message = ['type' => 'danger', 'text' => 'Error en la consulta: ' . $conn->error];
        }
    }
}

// Búsqueda de productos
$search_query = null;
$search_result = null;
$is_searching = false;

if (!empty($_GET['search'])) {
    $is_searching = true;
    $search_query = trim($_GET['search']);
    $search_term = '%' . $conn->real_escape_string($search_query) . '%';

    $stmt = $conn->prepare("SELECT * FROM productos WHERE nombre LIKE ? OR descripcion LIKE ? LIMIT 20");
    if ($stmt) {
        $stmt->bind_param('ss', $search_term, $search_term);
        $stmt->execute();
        $search_result = $stmt->get_result();
        $stmt->close();
    }
}

$result = $conn->query("SELECT * FROM productos");

$page_title = 'Gestión de Productos - Farmacia';
$current_page = 'productos';
include("../../templates/nav_header.php");
?>

<div class="productos-container">
    <header class="page-header">
        <h2>📦 Gestión de Productos</h2>
        <p class="subtitle">Administra el inventario de medicamentos y productos de la farmacia.</p>
        <button class="btn btn-primary" id="openModalBtn">➕ Nuevo Producto</button>
    </header>

    <!-- Buscador -->
    <div class="search-section">
        <form method="get" class="search-form">
            <div class="search-input-wrapper">
                <input type="text" name="search" class="search-input" placeholder="🔍 Buscar medicamento por nombre..." value="<?= htmlspecialchars($search_query ?? ''); ?>">
                <button type="submit" class="btn btn-primary search-btn">Buscar</button>
                <?php if ($is_searching): ?>
                    <a href="index.php" class="btn btn-outline search-clear">Limpiar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= htmlspecialchars($message['type']); ?>">
            <?= htmlspecialchars($message['text']); ?>
        </div>
    <?php endif; ?>

    <!-- Sección de búsqueda -->
    <?php if ($is_searching): ?>
        <div class="search-results-header">
            <h3>Resultados de búsqueda para: "<?= htmlspecialchars($search_query); ?>"</h3>
        </div>

        <?php if ($search_result && $search_result->num_rows > 0): ?>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $search_result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= sprintf("%03d", $row['id']) ?></td>
                            <td><strong><?= htmlspecialchars($row['nombre']) ?></strong></td>
                            <td><span style="color: #27ae60; font-weight: 600;">$<?= number_format($row['precio'], 2) ?></span></td>
                            <td>
                                <span style="background: <?= $row['stock'] > 10 ? '#d5f4e6' : '#fadbd8' ?>; padding: 4px 8px; border-radius: 4px; font-weight: 500;">
                                    <?= $row['stock'] ?> unidades
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-edit edit-btn" style="padding: 6px 10px; font-size: 12px;"
                                    data-id="<?= $row['id'] ?>"
                                    data-nombre="<?= htmlspecialchars($row['nombre'], ENT_QUOTES) ?>"
                                    data-descripcion="<?= htmlspecialchars($row['descripcion'], ENT_QUOTES) ?>"
                                    data-precio="<?= htmlspecialchars($row['precio'], ENT_QUOTES) ?>"
                                    data-stock="<?= htmlspecialchars($row['stock'], ENT_QUOTES) ?>"
                                    data-fecha_vencimiento="<?= htmlspecialchars($row['fecha_vencimiento'], ENT_QUOTES) ?>"
                                    data-categoria_id="<?= htmlspecialchars($row['categoria_id'], ENT_QUOTES) ?>">
                                    ✏️ Editar
                                </button>
                                <button type="button" class="btn btn-delete delete-btn" style="padding: 6px 10px; font-size: 12px; margin-left: 5px;"
                                    data-id="<?= $row['id'] ?>"
                                    data-nombre="<?= htmlspecialchars($row['nombre'], ENT_QUOTES) ?>">
                                    🗑️ Eliminar
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty">
                <span>❌</span>
                <span><strong>Medicamento no existente.</strong> No se encontró ningún producto con "<?= htmlspecialchars($search_query); ?>". <a href="index.php" style="color: inherit; text-decoration: underline; font-weight: bold;">Ver todos los medicamentos</a></span>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Tabla de todos los productos -->
    <?php if (!$is_searching && $result->num_rows > 0): ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= sprintf("%03d", $row['id']) ?></td>
                        <td><strong><?= htmlspecialchars($row['nombre']) ?></strong></td>
                        <td><span style="color: #27ae60; font-weight: 600;">$<?= number_format($row['precio'], 2) ?></span></td>
                        <td>
                            <span style="background: <?= $row['stock'] > 10 ? '#d5f4e6' : '#fadbd8' ?>; padding: 4px 8px; border-radius: 4px; font-weight: 500;">
                                <?= $row['stock'] ?> unidades
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-edit edit-btn" style="padding: 6px 10px; font-size: 12px;"
                                data-id="<?= $row['id'] ?>"
                                data-nombre="<?= htmlspecialchars($row['nombre'], ENT_QUOTES) ?>"
                                data-descripcion="<?= htmlspecialchars($row['descripcion'], ENT_QUOTES) ?>"
                                data-precio="<?= htmlspecialchars($row['precio'], ENT_QUOTES) ?>"
                                data-stock="<?= htmlspecialchars($row['stock'], ENT_QUOTES) ?>"
                                data-fecha_vencimiento="<?= htmlspecialchars($row['fecha_vencimiento'], ENT_QUOTES) ?>"
                                data-categoria_id="<?= htmlspecialchars($row['categoria_id'], ENT_QUOTES) ?>">
                                ✏️ Editar
                            </button>
                            <button type="button" class="btn btn-delete delete-btn" style="padding: 6px 10px; font-size: 12px; margin-left: 5px;"
                                data-id="<?= $row['id'] ?>"
                                data-nombre="<?= htmlspecialchars($row['nombre'], ENT_QUOTES) ?>">
                                🗑️ Eliminar
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        <div class="empty">
            <span>⚠️</span>
            <span>No hay productos registrados. <a href="#" id="openModalLink" style="color: inherit; text-decoration: underline; font-weight: bold;">Crear el primero ahora</a></span>
        </div>
    <?php endif; ?>

    <!-- Fin de tabla de todos los productos -->
    <style>
        .productos-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Sección de búsqueda */
        .search-section {
            margin-bottom: 24px;
            animation: slideInDown 0.3s ease-out;
        }

        .search-form {
            width: 100%;
        }

        .search-input-wrapper {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-input {
            flex: 1;
            min-width: 250px;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }

        .search-input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .search-btn {
            padding: 12px 20px;
            white-space: nowrap;
        }

        .search-clear {
            padding: 12px 20px;
        }

        .search-results-header {
            margin: 20px 0;
            padding: 12px 16px;
            background: rgba(52, 152, 219, 0.08);
            border-left: 4px solid #3498db;
            border-radius: 6px;
        }

        .search-results-header h3 {
            margin: 0;
            color: #3498db;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .search-input-wrapper {
                flex-direction: column;
                align-items: stretch;
            }

            .search-input {
                min-width: 100%;
                width: 100%;
            }

            .search-btn,
            .search-clear {
                width: 100%;
                text-align: center;
            }
        }

        /* Modal simple */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
            padding: 20px;
        }

        .modal-backdrop.active {
            display: flex;
        }

        .modal-dialog {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
            padding: 24px;
            position: relative;
            animation: fadeIn 0.25s ease both;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 20px;
        }

        .modal-close {
            background: transparent;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #333;
        }

        .modal-form label {
            display: block;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .modal-form input,
        .modal-form textarea,
        .modal-form select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e0;
            margin-bottom: 14px;
            font-size: 14px;
        }

        .modal-form textarea {
            resize: vertical;
            min-height: 80px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 10px;
        }
    </style>

    <div class="modal-backdrop" id="productModal">
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="modal-header">
                <h3 id="modalTitle">Crear Producto</h3>
                <button class="modal-close" id="closeModalBtn" aria-label="Cerrar">✕</button>
            </div>
            <form class="modal-form" method="post" action="">
                <input type="hidden" name="create_product" value="1">

                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" required maxlength="150" placeholder="Nombre del producto">

                <label for="descripcion">Descripción</label>
                <textarea name="descripcion" id="descripcion" maxlength="500" placeholder="Descripción opcional"></textarea>

                <label for="precio">Precio</label>
                <input type="number" step="0.01" name="precio" id="precio" required min="0" placeholder="0.00">

                <label for="stock">Stock</label>
                <input type="number" name="stock" id="stock" required min="0" placeholder="0">

                <label for="fecha_vencimiento">Fecha de vencimiento</label>
                <input type="date" name="fecha_vencimiento" id="fecha_vencimiento">

                <label for="categoria_id">Categoría</label>
                <input type="number" name="categoria_id" id="categoria_id" required min="1" placeholder="1">

                <div class="modal-actions">
                    <button type="button" class="btn btn-outline" id="closeModalBtn2">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-backdrop" id="editProductModal">
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
            <div class="modal-header">
                <h3 id="editModalTitle">Editar Producto</h3>
                <button class="modal-close" id="closeEditModalBtn" aria-label="Cerrar">✕</button>
            </div>
            <form class="modal-form" method="post" action="">
                <input type="hidden" name="update_product" value="1">
                <input type="hidden" name="id" id="edit_id" value="">

                <label for="edit_nombre">Nombre</label>
                <input type="text" name="nombre" id="edit_nombre" required maxlength="150" placeholder="Nombre del producto">

                <label for="edit_descripcion">Descripción</label>
                <textarea name="descripcion" id="edit_descripcion" maxlength="500" placeholder="Descripción opcional"></textarea>

                <label for="edit_precio">Precio</label>
                <input type="number" step="0.01" name="precio" id="edit_precio" required min="0" placeholder="0.00">

                <label for="edit_stock">Stock</label>
                <input type="number" name="stock" id="edit_stock" required min="0" placeholder="0">

                <label for="edit_fecha_vencimiento">Fecha de vencimiento</label>
                <input type="date" name="fecha_vencimiento" id="edit_fecha_vencimiento">

                <label for="edit_categoria_id">Categoría</label>
                <input type="number" name="categoria_id" id="edit_categoria_id" required min="1" placeholder="1">

                <div class="modal-actions">
                    <button type="button" class="btn btn-outline" id="cancelEditModalBtn">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-backdrop" id="deleteConfirmModal">
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
            <div class="modal-header">
                <h3 id="deleteModalTitle">Eliminar Producto</h3>
                <button class="modal-close" id="closeDeleteModalBtn" aria-label="Cerrar">✕</button>
            </div>
            <form class="modal-form" method="post" action="">
                <input type="hidden" name="delete_product" value="1">
                <input type="hidden" name="id" id="delete_id" value="">

                <p>¿Estás seguro de que deseas eliminar el producto <strong id="delete_product_name"></strong>?</p>

                <div class="modal-actions">
                    <button type="button" class="btn btn-outline" id="cancelDeleteModalBtn">Cancelar</button>
                    <button type="submit" class="btn btn-delete">Eliminar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const openModalBtn = document.getElementById('openModalBtn');
        const openModalLink = document.getElementById('openModalLink');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const closeModalBtn2 = document.getElementById('closeModalBtn2');
        const productModal = document.getElementById('productModal');

        const editProductModal = document.getElementById('editProductModal');
        const closeEditModalBtn = document.getElementById('closeEditModalBtn');
        const cancelEditModalBtn = document.getElementById('cancelEditModalBtn');

        const deleteConfirmModal = document.getElementById('deleteConfirmModal');
        const closeDeleteModalBtn = document.getElementById('closeDeleteModalBtn');
        const cancelDeleteModalBtn = document.getElementById('cancelDeleteModalBtn');
        const deleteProductName = document.getElementById('delete_product_name');
        const deleteIdInput = document.getElementById('delete_id');

        function showModal(modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function hideModal(modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        openModalBtn && openModalBtn.addEventListener('click', () => showModal(productModal));
        openModalLink && openModalLink.addEventListener('click', (event) => { event.preventDefault(); showModal(productModal); });
        closeModalBtn && closeModalBtn.addEventListener('click', () => hideModal(productModal));
        closeModalBtn2 && closeModalBtn2.addEventListener('click', () => hideModal(productModal));

        productModal && productModal.addEventListener('click', (event) => { if (event.target === productModal) hideModal(productModal); });

        // Editar producto
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', () => {
                document.getElementById('edit_id').value = button.dataset.id;
                document.getElementById('edit_nombre').value = button.dataset.nombre;
                document.getElementById('edit_descripcion').value = button.dataset.descripcion;
                document.getElementById('edit_precio').value = button.dataset.precio;
                document.getElementById('edit_stock').value = button.dataset.stock;
                document.getElementById('edit_fecha_vencimiento').value = button.dataset.fecha_vencimiento;
                document.getElementById('edit_categoria_id').value = button.dataset.categoria_id;
                showModal(editProductModal);
            });
        });

        closeEditModalBtn && closeEditModalBtn.addEventListener('click', () => hideModal(editProductModal));
        cancelEditModalBtn && cancelEditModalBtn.addEventListener('click', () => hideModal(editProductModal));
        editProductModal && editProductModal.addEventListener('click', (event) => { if (event.target === editProductModal) hideModal(editProductModal); });

        // Eliminar producto
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', () => {
                deleteProductName.innerText = button.dataset.nombre;
                deleteIdInput.value = button.dataset.id;
                showModal(deleteConfirmModal);
            });
        });

        closeDeleteModalBtn && closeDeleteModalBtn.addEventListener('click', () => hideModal(deleteConfirmModal));
        cancelDeleteModalBtn && cancelDeleteModalBtn.addEventListener('click', () => hideModal(deleteConfirmModal));
        deleteConfirmModal && deleteConfirmModal.addEventListener('click', (event) => { if (event.target === deleteConfirmModal) hideModal(deleteConfirmModal); });
    </script>

<?php include("../../templates/nav_footer.php"); ?>