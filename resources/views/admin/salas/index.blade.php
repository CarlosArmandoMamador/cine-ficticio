@extends('layouts.app')

@section('titulo', 'Salas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Salas</h1>
    <a href="{{ route('admin.salas.create') }}" class="btn btn-primary">Nueva sala</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Asientos activos</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($salas as $sala)
                    <tr>
                        <td>{{ $sala->nombre }}</td>
                        <td>{{ $sala->tipo->etiqueta() }}</td>
                        <td>{{ $sala->asientos_activos_count }}</td>
                        <td>
                            <span class="badge {{ $sala->estaActiva() ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $sala->estado->etiqueta() }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.salas.asientos.index', $sala) }}" class="btn btn-sm btn-outline-secondary">Asientos</a>
                            <a href="{{ route('admin.salas.edit', $sala) }}" class="btn btn-sm btn-outline-primary">Editar</a>

                            @if ($sala->estaActiva())
                                <form method="POST" action="{{ route('admin.salas.desactivar', $sala) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Desactivar</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.salas.activar', $sala) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">Activar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No hay salas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $salas->links() }}
</div>
@endsection