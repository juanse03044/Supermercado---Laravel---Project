const contenedorInvisible = document.querySelector('.contenedorInvisible');
const botonCerrar = document.querySelectorAll('.cerrar')
const contenedorInvisibleRegister = document.querySelector('.contenedorInvisibleRegistro');
const botonRegistrar = document.querySelector('.botonRegistrar');
const botonCarrito = document.querySelectorAll('.carrito'); 
const totalUI = document.querySelector('.total');


window.addEventListener('load', ()=>{

    setTimeout(()=>{
        contenedorInvisible.style.opacity = '1';
        contenedorInvisible.classList.add('mostrar');

    },3000);

});

document.querySelector('.registrarBoton').addEventListener('click', function() {
    document.querySelector('form').submit();
});

botonRegistrar.addEventListener('click',()=>{
    
    contenedorInvisible.style.opacity = '0';
    contenedorInvisible.classList.remove('mostrar');
    contenedorInvisibleRegister.style.opacity = '1';
    contenedorInvisibleRegister.classList.add('mostrarRegister');
});

botonCerrar.forEach(boton => {
    boton.addEventListener('click',(e)=>{
        e.preventDefault();
        contenedorInvisibleRegister.style.opacity = '0';
        contenedorInvisibleRegister.classList.remove('mostrarRegister');
        contenedorInvisible.style.opacity = '0';
        contenedorInvisible.classList.remove('mostrar');
    });
});



let carritoProductos = {}; 
// ejemplo estructura:
// { "pastas": { precio: "$3.49", cantidad: 2 } }




function agregarCarrito(nombre, precio){
    if (!carritoProductos[nombre]) {
        carritoProductos[nombre] = {
            precio: precio,
            cantidad: 1
        };
    } else {
        carritoProductos[nombre].cantidad++;
    }

    actualizarCarritoUI();
}


botonCarrito.forEach(function(boton){
    boton.addEventListener('click', function(e){
    const producto = e.target.closest('.productos')

    const nombreProducto = producto.querySelector('.info h3:first-child').textContent;
    const precioProducto = producto.querySelector('.info h3:last-child').textContent;

    agregarCarrito(nombreProducto, precioProducto);
    actualizarCarritoUI();

})});

function calcularTotal(){
    let total = 0;
    for (let nombre in carritoProductos) {
        const item = carritoProductos[nombre];

        // quitar el símbolo $
        const precioNumerico = parseFloat(item.precio.replace('$', ''));

        total += precioNumerico * item.cantidad;


}
    return total.toFixed(2); // lo regresa con 2 decimales
}

function actualizarCarritoUI() {
    carrito.innerHTML = "";

    for (let nombre in carritoProductos) {
        const item = carritoProductos[nombre];

        const p = document.createElement('p');
        const boton = document.createElement('button')
        p.textContent = `${nombre} - ${item.precio} x${item.cantidad}`;
        boton.textContent= "Eliminar";
        boton.classList.add("eliminarProducto")
        boton.setAttribute("data-nombre", nombre)

        const itemDiv = document.createElement('div');
itemDiv.classList.add('item-carrito');

itemDiv.appendChild(p);
itemDiv.appendChild(boton);

carrito.appendChild(itemDiv);
    }

    totalUI.textContent = "Total: $" + calcularTotal();
}


botonarrito.addEventListener('click', function(e) {
    if (e.target.classList.contains('eliminarProducto')) {
        const nombre = e.target.getAttribute('data-nombre');

        // Lo borramos del objeto
    if (carritoProductos[nombre].cantidad > 1) {
    carritoProductos[nombre].cantidad--;
} else {
    delete carritoProductos[nombre]; 

actualizarCarritoUI();
    }
}});