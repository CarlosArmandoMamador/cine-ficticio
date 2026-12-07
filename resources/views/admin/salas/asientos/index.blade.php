@extends('layouts.app')

@section('titulo', 'Asientos de '.$sala->nombre)

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Asientos de {{ $sala->nombre }}</h1>
    <a href="{{ route('admin.salas.index') }}" class="btn btn-outline-secondary">Volver a salas</a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="mb-3 small">
            <span class="badge text-bg-primary">Estándar</span>
            <span class="badge text-bg-warning">Preferente</span>
            <span class="badge text-bg-info">Accesible</span>
            <span class="badge text-bg-secondary">Inactivo</span>
            <span class="text-muted ms-2">Haz clic en un asiento para editarlo.</span>
        </div>

        <div class="text-center bg-dark text-white rounded py-1 mb-3 small">PANTALLA</div>

        <div class="overflow-auto">
            @forelse ($filas as $letra => $asientos)
                <div class="d-flex align-items-center gap-1 mb-1">
                    <strong class="me-2" style="width: 1.5rem;">{{ $letra }}</strong>
                    @foreach ($asientos as $asiento)
                        @php
                            if (! $asiento->estaActivo()) {
                                $color = 'btn-secondary';
                            } elseif ($asiento->tipo === \App\Enums\TipoAsiento::Preferente) {
                                $color = 'btn-warning';
                            } elseif ($asiento->tipo === \App\Enums\TipoAsiento::Accesible) {
                                $color = 'btn-info';
                            } else {
                                $color = 'btn-primary';
                            }
                        @endphp
                        <a href="{{ route('admin.salas.asientos.edit', [$sala, $asiento]) }}"
                           class="btn btn-sm {{ $color }} {{ $asiento->estaActivo() ? '' : 'opacity-50' }}"
                           style="min-width: 2.5rem;"
                           title="{{ $asiento->codigo() }} · {{ $asiento->tipo->etiqueta() }} · {{ $asiento->estado->etiqueta() }}">
                            {{ $asiento->numero }}
                        </a>
                    @endforeach
                </div>
            @empty
                <p class="text-muted mb-0">Esta sala no tiene asientos.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection