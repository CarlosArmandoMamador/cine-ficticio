@extends('layouts.app')

@section('titulo', 'Películas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Películas</h1>
    <a href="{{ route('admin.peliculas.create') }}" class="btn btn-primary">Nueva película</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Género</th>
                    <th>Duración</th>
                    <th>Clasificación</th>
                    <th>Estreno</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peliculas as $pelicula)
                    <tr>
                        <td>{{ $pelicula->titulo }}</td>
                        <td>{{ $pelicula->genero->nombre }}</td>
                        <td>{{ $pelicula->duracion }} min</td>
                        <td>{{ $pelicula->clasificacion->etiqueta() }}</td>
                        <td>{{ $pelicula->fecha_estreno->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge {{ $pelicula->estado === \App\Enums\EstadoRegistro::Activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $pelicula->estado->etiqueta() }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.peliculas.edit', $pelicula) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No hay películas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $peliculas->links() }}
</div>
@endsection
