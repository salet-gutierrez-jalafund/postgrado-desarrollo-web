<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo', 'Práctica 1')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        nav { background: #7a1f3d; padding: 12px 24px; }
        nav a { color: #fff; margin-right: 20px; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        .container { padding: 24px; max-width: 960px; margin: auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        th, td { border: 1px solid #444; padding: 8px 12px; text-align: left; }
        th { background: #7a1f3d; color: #fff; }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('inicio') }}">Inicio</a>
    <a href="{{ route('acerca') }}">Acerca de</a>
    <a href="{{ route('vehiculos.index') }}">Vehículos</a>
</nav>

<div class="container">
    @yield('contenido')
</div>
</body>
</html>