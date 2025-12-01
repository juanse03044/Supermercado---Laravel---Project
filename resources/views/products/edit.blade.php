@extends('layouts.app')

@section('content')
    <h1>Editar Producto</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ old('name', $product->name) }}" required><br><br>
        <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required><br><br>
        <textarea name="description" required>{{ old('description', $product->description) }}</textarea><br><br>

        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" width="100" alt="Imagen">
        @endif

        <input type="file" name="image"><br><br>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
@endsection
