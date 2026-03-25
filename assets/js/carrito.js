let carrito = [];

function agregarProducto(id, nombre, precio) {
    carrito.push({ id, nombre, precio, cantidad: 1 });
    console.log(carrito);
}