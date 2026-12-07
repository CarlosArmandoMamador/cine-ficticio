@extends('layouts.app')

@section('titulo', 'Funciones')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Funciones</h1>
    <a href="{{ route('admin.funciones.create') }}" class="btn btn-primary">Programar función</a>
</div>

<ul class="nav nav-pills mb-3">
    @foreach (['proximas' => 'Próximas', 'pasadas' => 'Pasadas', 'todas' => 'Todas'] as $clave => $texto)
        <li class="nav-item">
            <a class="nav-link {{ $periodo === $clave ? 'active' : '' }}"
               href="{{ route('admin.funciones.index', ['periodo' => $clave]) }}">{{ $texto }}</a>
        </li>
    @endforeach
</ul>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Película</th>
                    <th>Sala</th>
                    <th>Inicio</th>
                    <th>Fin (con limpieza)</th>
                    <th>Precio</th>
                    <th>Situación</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($funciones as $funcion)
                    @php
                        $clase = match ($funcion->situacion()) {
                            'Programada' => 'text-bg-success',
                            'En curso' => 'text-bg-warning',
                            'Cancelada' => 'text-bg-danger',
                            default => 'text-bg-secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{ $funcion->pelicula->titulo }}</td>
                        <td>
                            {{ $funcion->sala->nombre }}
                            <span class="text-muted small">({{ $funcion->sala->tipo->etiqueta() }})</span>
                        </td>
                        <td>{{ $funcion->fecha_hora_inicio->format('d/m/Y H:i') }}</td>
                        <td>{{ $funcion->fecha_hora_fin->format('d/m/Y H:i') }}</td>
                        <td>${{ number_format((float) $funcion->precio, 2) }}</td>
                        <td><span class="badge {{ $clase }}">{{ $funcion->situacion() }}</span></td>
                        <td class="text-end">
                            @if ($funcion->esModificable())
                                <a href="{{ route('admin.funciones.edit', $funcion) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="POST" action="{{ route('admin.funciones.cancelar', $funcion) }}" class="d-inline"
                                      onsubmit="return confirm('¿Cancelar esta función? Esta acción no se puede deshacer.');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancelar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No hay funciones en este periodo.</td>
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