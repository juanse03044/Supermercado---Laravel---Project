{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Supermercado</title>
</head>
<body>
    <header>
        <h1>Mi Supermercado</h1>
    </header>

    <main>
        @yield('content') <!-- Aquí Laravel pondrá cada vista -->
    </main>

    <footer>
        <p>© 2025 Mi Supermercado</p>
    </footer>
</body>
</html>
