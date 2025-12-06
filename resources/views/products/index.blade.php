<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=initial-scale=1.0">
    <title>Document</title>
    <link rel="Stylesheet" href="{{asset('css/index.css')}}">
</head>
<body>
<div class="botonesAdministrador">

    <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="btnLogout">
        Cerrar Sesión
    </button>
</form>
    @section('content')
    @auth
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('products.create') }}">
            <button class="crearProd">Crear Producto</button>
        </a>

        <div class="crear-categoria">
                <a href="{{ route('categories.create') }}">
                <button>Crear Categoría</button>
                </a>
        </div>
    @endif
@endauth
</div>
    <div class="contenedorInvisible">
        <div class="formulario">
        
            <div class="ingreso">
                <h1 class="inicioSesion">Iniciar Sesion</h1><br>


        <form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Correo: </label><br>
    <input type="text" name="email"><br><br>

    <label>Contraseña: </label><br>
    <input type="password" name="password"><br>

    <div class="links">
        <p>Forgot your password?</p>
        <p class="botonRegistrar">Registrarse</p>
    </div>

    <button class="ingresar">Ingresar</button>
</form>

            <button class="cerrar">cerrar</button>
            </div>
        </div>
        </div>

<div class="contenedorInvisibleRegistro" id="registroVentana">
    <div class="formularioRegistro">

            <h1 class="tituloRegistro">Registrarse</h1><br>
            
            <div class="registro">

            <form action="{{route('registro.store')}}" method="POST">
                @csrf
                <label>Usuario: </label><br>
                <input type="text" name="name"><br><br>

                <label>Correo: </label><br>
                <input type="text" name="email"><br><br>

                <label>Contraseña: </label><br>
                <input type="password" name="password"><br><br>

                <label>Confirmar contraseña: </label><br>
                <input type="password" name="password_confirmation"><br><br>

                <label>Rol: </label><br>
                <select name="role" required>
                    <option value="user">Usuario</option>
                    <option value="admin">Administrador</option>
                </select>

                <button type="submit" class="registrarBoton">Registrarse</button>

    
            </form>

        </div>

        <button class="cerrarRegister">Cerrar</button>
    </div>
</div>


    <div class="header">
        All you can buy is here
    </div>

    <div class="nav">
        <div class="items">
            
        @foreach($categories as $category)
    @if($category->id == 1) <!-- Ejemplo: categoría "aseo" -->
        <a href="{{ route('products.aseo') }}">
    @else
        <a href="{{ route('products.byCategory', $category->id) }}">
    @endif
            <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}">
            <h2>{{ $category->name }}</h2>
        </a>
@endforeach
        </div>
    </div>

        <div class="contenidoProductos">
            <div class="productos">
                <img src="{{asset('img/imagenes/pasta.png')}}">

                <div class="info">
                    <h3>pastas</h3>
                    <h3>$3.49</h3>

                </div>

                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/atun.png')}}">
            <div class="info">
                    <h3>atun</h3>
                    <h3>$2.95</h3>

                </div>
                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/bebida.png')}}">
                <div class="info">
                    <h3>mazato</h3>
                    <h3>$5.80</h3>

                </div>
                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/mantequilla.png')}}">
                <div class="info">
                    <h3>mantequilla</h3>
                    <h3>$12.50</h3>

                </div>
                

                <button class="carrito">ADD CART</button>

            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/queso.png')}} ">
            <div class="info">
                    <h3>Queso</h3>
                    <h3>$14.99</h3>
                </div>

                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/huevos.png')}}">
                <div class="info">
                    <h3>huevos</h3>
                    <h3>$4.75</h3>

                </div>


                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/edamame.png')}}">
            <div class="info">
                <h3>edamame</h3>
                <h3>$3.65</h3>


            </div>
    

                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/ambientador.png')}}">

                <div class="info">
                    <h3>ambientador</h3>
                    <h3>$9.50</h3>

                </div>

                <button class="carrito">ADD CART</button>


            </div>

    @foreach($products as $product)

        <div class="productos">

            <img src="{{  asset('storage/' . $product->product_image) }}" alt="{{ $product->product_name }}">
            <div class="info">
                <h3>{{ $product->product_name }}</h3>
                <h3>${{ $product->product_price }}</h3>
            </div>
            <button class="carrito">ADD CART</button>
        @auth    
            @if(Auth::user()->role === 'admin')

           <a href="{{ route('products.edit', $product->id) }}">
            <button >Editar</button>
            </a> 

            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')

    <button type="submit" onclick="return confirm('¿Seguro de eliminar?')" class="btn btn-danger">
        Eliminar
    </button>
</form>
@endif
@endauth
        </div>
    @endforeach

    
    


            <div class="productos">
                <div class="contenedor-carrito">

                </div>

                <div class="total"></div>
            </div>



        </div>

    <div class="footer"></div>
    

    <script src="{{asset('js/index.js')}}"></script>

</body>
</html>