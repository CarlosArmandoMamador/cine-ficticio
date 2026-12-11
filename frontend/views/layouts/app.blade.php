<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link href="{{ asset('assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('inicio') }}">{{ config('app.name') }}</a>

        @auth
            <ul class="navbar-nav me-auto">
                @if (auth()->user()->tieneRol(\App\Enums\Rol::Administrador))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}">Usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.generos.*') ? 'active' : '' }}" href="{{ route('admin.generos.index') }}">Géneros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.peliculas.*') ? 'active' : '' }}" href="{{ route('admin.peliculas.index') }}">Películas</a>
                    </li>
                                        <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs('admin.salas.*') ? 'active' : '' }}" href="{{ route('admin.salas.index') }}">Salas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.funciones.*') ? 'active' : '' }}" href="{{ route('admin.funciones.index') }}">Funciones</a>
                    </li>
                @endif

                @if (auth()->user()->tieneRol(\App\Enums\Rol::Cliente))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cliente.catalogo') ? 'active' : '' }}" href="{{ route('cliente.catalogo') }}">Catálogo</a>
                    </li>
                @endif

                @if (auth()->user()->tieneRol(\App\Enums\Rol::Empleado))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('empleado.catalogo') ? 'active' : '' }}" href="{{ route('empleado.catalogo') }}">Catálogo</a>
                    </li>
                @endif
            </ul>

            <div class="d-flex align-items-center gap-3">
                <span class="navbar-text">
                    {{ auth()->user()->nombre }} ({{ auth()->user()->rol->etiqueta() }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<main class="container py-4">
    @if (session('exito'))
        <div class="alert alert-success" role="alert">{{ session('exito') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    @yield('contenido')
</main>

<script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>