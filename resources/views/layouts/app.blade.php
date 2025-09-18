<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TO DO LIST</title>
    <!-- Estilos Simple CSS -->
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header>
        <h1 style="color: white;">TO DO LIST</h1>
        <nav>
            <a href="{{ route('tareas.index') }}">Tareas</a> |
            <a href="{{ route('categorias.index') }}">Categorías</a> |
            <a href="{{ route('etiquetas.index') }}">Etiquetas</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Scripts Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
