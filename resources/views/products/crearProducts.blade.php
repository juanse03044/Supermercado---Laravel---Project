<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="Stylesheet" href="{{asset('css/crearProducts.css')}}">
</head>
<body>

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
    @php $cats = $categories ?? collect(); @endphp

<select name="category_id" required>
    @foreach($cats as $cat)
        <option value="{{ $cat->id }}" 
            {{ (isset($product) && $product->category_id == $cat->id) ? 'selected' : '' }}>
            {{ $cat->name }}
        </option>
    @endforeach
</select>

    <br><br>
    <input type="submit" class="botonCrear"value="Crear Producto">
</form>
</div>

</body>
</html>