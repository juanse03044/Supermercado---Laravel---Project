<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }}</title>

    {{-- Usa el mismo CSS de bebidas para que no tengas que crear otro --}}
    <link rel="stylesheet" href="{{ asset('css/bebidas.css') }}">
</head>
<body>

<h1 style="text-align:center; margin:20px 0;">
    {{ $category->name }}
</h1>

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

{{-- Contenedor del carrito (si lo usas) --}}
<div class="productos">
    <div class="contenedor-carrito"></div>
    <div class="total"></div>
</div>

<script src="{{ asset('js/bebidas.js') }}"></script>

</body>
</html>
