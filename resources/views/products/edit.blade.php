
    <h1>Editar Producto</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}" required placeholder="Ingrese el nombre del producto"><br><br>
        <input type="number" name="product_price" value="{{ old('product_price', $product->product_price) }}" step="0.01" required placeholder="Ingrese el precio del"><br><br>

        @if($product->product_image)
            <img src="{{ asset('storage/' . $product->product_image) }}" width="100" alt="Imagen">
        @endif

        <input type="file" name="product_image"><br><br>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
