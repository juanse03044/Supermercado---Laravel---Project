<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="Stylesheet" href="{{asset('css/crearProducts.css')}}">
</head>
<body>
@extends('layouts.app')
@section('content')
<div class="container">
    <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <label>Nombre del producto:</label><br>
    <input type="text" name="product_name" required><br><br>
    <br>
    <label>Precio del producto:</label><br>
    <input type="number" name="product_price" step="0.01" required><br><br>
    <label>Imagen del producto:</label><br>
    <input type="file" name="product_image" required><br><br>
    <br>
    <label>Categoria:</label><br>
    <select name="category" required><br><br>
        <option value="bebidas">Bebidas</option>
        <option value="comidas">Comidas</option>
        <option value="aseo">Aseo</option>
    </select>
    <br><br>
    <input type="submit" class="botonCrear"value="Crear Producto">
</form>
</div>
@endsection

</body>
</html>