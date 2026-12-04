<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Concesionario')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('catalogo.index') }}">Concesionario</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <div class="navbar-nav me-auto">
                <a class="nav-link {{ request()->routeIs('catalogo.*') || request()->routeIs('home') ? 'active' : '' }}"
                   href="{{ route('catalogo.index') }}">Catálogo</a>
                @auth
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Menú</a>
                    @unless (auth()->user()->esAdmin())
                        <a class="nav-link {{ request()->routeIs('citas.*') ? 'active' : '' }}" href="{{ route('citas.index') }}">Mis citas</a>
                        <a class="nav-link {{ request()->routeIs('favoritos.*') ? 'active' : '' }}" href="{{ route('favoritos.index') }}">Favoritos</a>
                    @endunless
                    @if (auth()->user()->esAdmin())
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Administración</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.autos.index') }}">Autos</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.marcas.index') }}">Marcas</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.modelos.index') }}">Modelos</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.citas.index') }}">Citas</a></li>
                            </ul>
                        </div>
                    @endif
                @endauth
            </div>

            <div class="navbar-nav align-items-lg-center gap-lg-2">
                @auth
                    <span class="navbar-text me-2">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Salir</button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Entrar</a>
                    <a class="btn btn-sm btn-primary" href="{{ route('register') }}">Registrarse</a>
                @endauth
            </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>