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