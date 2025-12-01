<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="Stylesheet" href="{{asset('css/bebidas.css')}}">
</head>
<body>
    <div class="header">
        All you can buy is here
    </div>

    <div class="contenidoProductos">
            <div class="productos">
                <img src="{{asset('img/imagenes/agua.png')}}">
                <div class="info">
                <h3>Agua</h3>
                <h3>$5</h3>
                </div>
                <button class="carrito">ADD CART</button>

            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/gaseosa.png')}}">
                <div class="info">
                    <h3>Gaseosa</h3>
                    <h3>$8.49</h3>
                </div>
                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/jugoNatural.png')}}">
                <div class="info">
                    <h3>Jugo Natural</h3>
                    <h3>$9.10</h3>
                </div>
                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/malteadas.png')}}">
                <div class="info">
                    <h3>Malteadas</h3>
                    <h3>$12.50</h3>

                </div>

                <button class="carrito">ADD CART</button>

            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/cervezas.png')}}">
                <div class="info">
                    <h3>Cerveza</h3>
                    <h3>$17.5</h3>

                </div>

                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/leche.png')}}">
                <div class="info">
                    <h3>Leche</h3>
                    <h3>$6.74</h3>

                </div>

                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/bebidasDeportivas.png')}}">

                <div class="info">
                    <h3>Bebida Deportiva</h3>
                    <h3>$8.13</h3>

                </div>

                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/licores.png')}}">

                <div class="info">
                    <h3>Licor</h3>
                    <h3>$20.21</h3>

                </div>

                <button class="carrito">ADD CART</button>


            </div>

            <div class="productos">
                <img src="{{asset('img/imagenes/bebidaVegetal.jpg')}}">

                <div class="info">
                    <h3>Bebida Vegetal</h3>
                    <h3>$6.41</h3>

                </div>

                <button class="carrito">ADD CART</button>


            </div>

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

            <div class="productos">
                <div class="contenedor-carrito">

                </div>

                <div class="total"></div>
            </div>


        </div>

        <script src="{{asset('js/bebidas.js')}}"></script>
    
</body>
</html>