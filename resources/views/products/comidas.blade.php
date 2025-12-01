<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/comidas.css')}}">
</head>
<body>
    <div class="header">
        All you can buy is here
    </div>

    <div class="contenidoProductos">
            <div class="productos">
                <img src="{{asset('img/imagenes/arroz.png')}}">
                <div class="info">
                <h3>arroz</h3>
                <h3>$3.09</h3>
                </div>
                <button class="boton-carrito">ADD CART</button>

            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/atun.png')}}">
                <div class="info">
                    <h3>atun</h3>
                    <h3>$2.95</h3>
                </div>
                <button class="boton-carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/verduras.png')}}">
                <div class="info">
                    <h3>verduras</h3>
                    <h3>$5.80</h3>
                </div>
                <button class="boton-carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/carne.png')}}">
                <div class="info">
                    <h3>carnes</h3>
                    <h3>$12.50</h3>

                </div>

                <button class="boton-carrito">ADD CART</button>

            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/pastas.png')}}">
                <div class="info">
                    <h3>pastas</h3>
                    <h3>$9.99</h3>

                </div>

                <button class="boton-carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/huevos.png')}}">
                <div class="info">
                    <h3>huevos</h3>
                    <h3>$4.75</h3>

                </div>

                <button class="boton-carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/edamame.png')}}">

                <div class="info">
                    <h3>edamame</h3>
                    <h3>$3.65</h3>

                </div>

                <button class="boton-carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/frijoles.png')}}">

                <div class="info">
                    <h3>frijoles</h3>
                    <h3>$12.30</h3>

                </div>

                <button class="boton-carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/maizpira.jpg')}}">

                <div class="info">
                    <h3>maiz pira</h3>
                    <h3>$12.30</h3>

                </div>

                <button class="boton-carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/dulces.png')}}">
                <div class="info">
                    <h3>dulces</h3>
                    <h3>$2.80</h3>

                </div>

                <button class="boton-carrito">ADD CART</button>


            </div>

            <div class="productos">
                @foreach($products as $product)
    <div class="productos">
        <img src="{{ asset('storage/'.$product->product_image) }}" alt="{{ $product->product_name }}">
        <div class="info">
            <h3>{{ $product->product_name }}</h3>
            <h3>${{ $product->product_price }}</h3>
        </div>
        <button class="carrito">ADD CART</button>
    </div>
@endforeach
</div>
            <div class="productos">

            <div class="contenedor-carrito">

            </div>

            <div class="total"></div>


                        </div>


                
            </div>

            




        </div>
    
        <script src="{{asset('js/comidas.js')}}"></script>
</body>
</html>