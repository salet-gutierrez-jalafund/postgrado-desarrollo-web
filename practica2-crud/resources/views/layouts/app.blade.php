<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo', 'Práctica 2 CRUD')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Práctica 2 CRUD</a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('personas.index') }}">Personas</a>
            <a class="nav-link" href="{{ route('empresas.index') }}">Empresas</a>
            <a class="nav-link" href="{{ route('proveedores.index') }}">Proveedores</a>
        </div>
    </div>
</nav>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('contenido')
</div>
</body>
</html>