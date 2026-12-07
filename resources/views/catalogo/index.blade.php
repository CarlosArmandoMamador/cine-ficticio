@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Catálogo de películas</h1>
</div>

<form method="GET" action="{{ route($rutaCatalogo) }}" class="row g-2 align-items-end mb-4">
    <div class="col-sm-6 col-md-4">
        <label for="genero" class="form-label">Filtrar por género</label>
        <select id="genero" name="genero" class="form-select">
            <option value="">Todos los géneros</option>
            @foreach ($generos as $genero)
                <option value="{{ $genero->id }}" @selected($generoId === $genero->id)>
                    {{ $genero->nombre }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filtrar</button>
        @if ($generoId)
            <a href="{{ route($rutaCatalogo) }}" class="btn btn-outline-secondary">Quitar filtro</a>
        @endif
    </div>
</form>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-3">
    @forelse ($peliculas as $pelicula)
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h2 class="h5 card-title">{{ $pelicula->titulo }}</h2>
                    <div class="mb-2">
                        <span class="badge text-bg-primary">{{ $pelicula->genero->nombre }}</span>
                        <span class="badge text-bg-dark">{{ $pelicula->clasificacion->etiqueta() }}</span>
                    </div>
                    <p class="card-text small text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($pelicula->sinopsis, 140) }}</p>
                                        <div class="small text-muted">
                        {{ $pelicula->duracion }} min · Estreno: {{ $pelicula->fecha_estreno->format('d/m/Y') }}
                    </div>
                    <a href="{{ route(\Illuminate\Support\Str::before($rutaCatalogo, '.') . '.funciones', $pelicula) }}"
                       class="btn btn-sm btn-primary mt-3">Ver funciones</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info mb-0">No hay películas para mostrar.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $peliculas->links() }}
</div>
@endsection
    