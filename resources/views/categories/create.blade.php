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
     <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="text" name="name" placeholder="Nombre de la categoría" required>
                <input type="file" name="image" required>
                <a href="{{ route('categories.create') }}">
                <button type="submit">Crear Categoría</button>
                </a>
            </form>
    </div>
</body>
</html>