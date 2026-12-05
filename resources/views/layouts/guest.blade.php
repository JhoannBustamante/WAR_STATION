<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WAR STATION')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
    </style>
</head>
<body>
<header class="bg-dark text-white py-3">
    <div class="container d-flex align-items-center justify-content-between">
        <h1 class="mb-0 h4">⚔ WAR STATION</h1>
        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Iniciar sesión</a>
    </div>
</header>

<main class="container mt-4 mb-5">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
