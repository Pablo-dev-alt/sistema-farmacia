let carrito = [];
let productos = [];

// Cargar productos al inicio
document.addEventListener('DOMContentLoaded', function() {
    cargarProductos();
    document.getElementById('buscar').addEventListener('input', filtrarProductos);
});

function cargarProductos() {
    const lista = document.getElementById('lista-productos');
    lista.innerHTML = '<p style="text-align: center; padding: 20px;">Cargando productos...</p>';

    console.log('Cargando productos...');

    fetch('obtener_productos.php')
        .then(res => {
            console.log('Respuesta HTTP:', res.status);
            if (!res.ok) {
                throw new Error('Error HTTP: ' + res.status);
            }
            return res.json();
        })
        .then(data => {
            console.log('Datos recibidos:', data);
            productos = data;
            renderProductos(productos);
        })
        .catch(error => {
            console.error('Error al cargar productos:', error);
            lista.innerHTML = '<p style="text-align: center; padding: 20px; color: red;">Error al cargar productos: ' + error.message + '</p>';
        });
}

function filtrarProductos() {
    const query = document.getElementById('buscar').value.toLowerCase();
    const filtrados = productos.filter(p => p.nombre.toLowerCase().includes(query));
    renderProductos(filtrados);
}

function renderProductos(productos) {
    const lista = document.getElementById('lista-productos');
    lista.innerHTML = '';
    productos.forEach(p => {
        const precio = Number(p.precio);
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'product-item';
        button.onclick = () => agregarProducto(p.id, p.nombre, precio);
        button.innerHTML = `
            <span>${p.nombre}</span>
            <strong>$${precio.toFixed(2)}</strong>
        `;
        lista.appendChild(button);
    });
}

function agregarProducto(id, nombre, precio) {
    precio = Number(precio);
    let item = carrito.find(p => p.id === id);

    if (item) {
        item.cantidad++;
    } else {
        carrito.push({ id, nombre, precio, cantidad: 1 });
    }

    renderCarrito();
}

function cambiarCantidad(id, delta) {
    let item = carrito.find(p => p.id === id);
    if (item) {
        item.cantidad += delta;
        if (item.cantidad <= 0) {
            eliminarProducto(id);
        } else {
            renderCarrito();
        }
    }
}

function eliminarProducto(id) {
    carrito = carrito.filter(p => p.id !== id);
    renderCarrito();
}

function renderCarrito() {
    let lista = document.getElementById("carrito");
    let total = 0;

    lista.innerHTML = "";

    carrito.forEach(p => {
        total += p.precio * p.cantidad;

        lista.innerHTML += `
            <li class="cart-item">
                <div class="item-info">
                    <span>${p.nombre}</span>
                    <span>$${p.precio.toFixed(2)} x ${p.cantidad} = $${(p.precio * p.cantidad).toFixed(2)}</span>
                </div>
                <div class="item-controls">
                    <button onclick="cambiarCantidad(${p.id}, -1)">➖</button>
                    <span>${p.cantidad}</span>
                    <button onclick="cambiarCantidad(${p.id}, 1)">➕</button>
                    <button onclick="eliminarProducto(${p.id})">❌</button>
                </div>
            </li>
        `;
    });

    document.getElementById("total").innerText = total.toFixed(2);
}

function finalizarVenta() {
    if (carrito.length === 0) {
        alert('El carrito está vacío');
        return;
    }

    fetch("procesar.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(carrito)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            generarTicket(data.venta_id);
            alert("Venta realizada exitosamente");
            carrito = [];
            renderCarrito();
        } else {
            alert("Error al procesar la venta");
        }
    });
}

function generarTicket(venta_id) {
    const ticket = {
        id: venta_id,
        fecha: new Date().toLocaleString(),
        items: carrito,
        total: carrito.reduce((sum, p) => sum + p.precio * p.cantidad, 0)
    };

    // Crear ventana emergente con el ticket
    const ticketWindow = window.open('', '_blank', 'width=400,height=600');
    ticketWindow.document.write(`
        <html>
        <head>
            <title>Ticket de Venta</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h2 { text-align: center; }
                ul { list-style: none; padding: 0; }
                li { margin: 10px 0; }
                .total { font-weight: bold; border-top: 1px solid #000; padding-top: 10px; }
            </style>
        </head>
        <body>
            <h2>Ticket de Venta #${ticket.id}</h2>
            <p>Fecha: ${ticket.fecha}</p>
            <ul>
                ${ticket.items.map(item => `<li>${item.nombre} x${item.cantidad} - $${(item.precio * item.cantidad).toFixed(2)}</li>`).join('')}
            </ul>
            <p class="total">Total: $${ticket.total.toFixed(2)}</p>
            <button onclick="window.print()">Imprimir</button>
        </body>
        </html>
    `);
}