@extends('layouts.app')

@section('titulo', 'Funciones de ' . $pelicula->titulo)

@section('contenido')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-2">{{ $pelicula->titulo }}</h1>
        <div>
            <span class="badge text-bg-primary">{{ $pelicula->genero->nombre }}</span>
            <span class="badge text-bg-dark">{{ $pelicula->clasificacion->etiqueta() }}</span>
            <span class="text-muted small ms-1">{{ $pelicula->duracion }} min</span>
        </div>
    </div>
    <a href="{{ route($rutaCatalogo) }}" class="btn btn-outline-secondary">Volver al catálogo</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Sala</th>
                    <th>Tipo</th>
                    <th>Precio por asiento</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($funciones as $funcion)
                    <tr>
                        <td>{{ $funcion->fecha_hora_inicio->format('d/m/Y') }}</td>
                        <td>{{ $funcion->fecha_hora_inicio->format('H:i') }}</td>
                        <td>{{ $funcion->sala->nombre }}</td>
                        <td>{{ $funcion->sala->tipo->etiqueta() }}</td>
                        <td>${{ number_format((float) $funcion->precio, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No hay funciones disponibles para esta película.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $funciones->links() }}
</div>
@endsection