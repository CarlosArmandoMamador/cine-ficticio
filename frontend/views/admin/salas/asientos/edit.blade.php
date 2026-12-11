@extends('layouts.app')

@section('titulo', 'Editar asiento '.$asiento->codigo())

@section('contenido')
<h1 class="h3 mb-3">Asiento {{ $asiento->codigo() }} · {{ $sala->nombre }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.salas.asientos.update', [$sala, $asiento]) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                    @foreach ($tipos as $opcion)
                        <option value="{{ $opcion->value }}"
                            @selected(old('tipo', $asiento->tipo->value) === $opcion->value)>
                            {{ $opcion->etiqueta() }}
                        </option>
                    @endforeach
                </select>
                <div class="form-text">El tipo es informativo: no cambia el precio.</div>
                @error('tipo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="estado" class="form-label">Estado</label>
                <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror" required>
                    @foreach ($estados as $opcion)
                        <option value="{{ $opcion->value }}"
                            @selected(old('estado', $asiento->estado->value) === $opcion->value)>
                            {{ $opcion->etiqueta() }}
                        </option>
                    @endforeach
                </select>
                @error('estado')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('admin.salas.asientos.index', $sala) }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection