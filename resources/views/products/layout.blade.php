<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Supermercado</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> {{-- Si tienes CSS --}}
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
        header { margin-bottom: 20px; }
        .btn { padding: 5px 10px; margin: 2px; border: none; cursor: pointer; border-radius: 4px; }
        .btn-warning { background: orange; color: white; }
        .btn-danger { background: red; color: white; }
        .btn-primary { background: blue; color: white; }
        .crearProd { background: green; color: white; padding: 8px 15px; border-radius: 5px; margin-bottom: 10px; }
        .producto { background: white; padding: 15px; margin-bottom: 10px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<header>
    <h1>Mi Supermercado</h1>
</header>

<main>
    @yield('content')
</main>

</body>
</html>
