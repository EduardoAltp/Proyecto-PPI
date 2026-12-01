<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Concesionario')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('catalogo.index') }}">Concesionario</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="{{ route('catalogo.index') }}">Catálogo</a>
            @auth
                <a class="nav-link" href="{{ route('citas.index') }}">Mis citas</a>
                <a class="nav-link" href="{{ route('favoritos.index') }}">Favoritos</a>
                @if (auth()->user()->esAdmin())
                    <a class="nav-link" href="{{ route('admin.autos.index') }}">Autos</a>
                    <a class="nav-link" href="{{ route('admin.marcas.index') }}">Marcas</a>
                    <a class="nav-link" href="{{ route('admin.modelos.index') }}">Modelos</a>
                    <a class="nav-link" href="{{ route('admin.citas.index') }}">Citas (admin)</a>
                @endif
            @endauth
        </div>
        <div class="navbar-nav">
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Salir</button>
                </form>
            @else
                <a class="nav-link" href="{{ route('login') }}">Entrar</a>
                <a class="nav-link" href="{{ route('register') }}">Registrarse</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenido')
</div>
</body>
</html>