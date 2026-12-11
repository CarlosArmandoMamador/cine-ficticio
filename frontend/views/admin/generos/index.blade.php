@extends('layouts.app')

@section('titulo', 'Géneros')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Géneros</h1>
    <a href="{{ route('admin.generos.create') }}" class="btn btn-primary">Nuevo género</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Películas</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($generos as $genero)
                    <tr>
                        <td>{{ $genero->nombre }}</td>
                        <td>{{ $genero->descripcion }}</td>
                        <td>{{ $genero->peliculas_count }}</td>
                        <td>
                            <span class="badge {{ $genero->estado === \App\Enums\EstadoRegistro::Activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $genero->estado->etiqueta() }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.generos.edit', $genero) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No hay géneros registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $generos->links() }}
</div>
@endsection