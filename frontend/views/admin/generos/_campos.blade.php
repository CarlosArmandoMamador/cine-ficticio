@php
    $esEdicion = isset($genero);
@endphp

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $esEdicion ? $genero->nombre : '') }}"
           class="form-control @error('nombre') is-invalid @enderror" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción (opcional)</label>
    <textarea id="descripcion" name="descripcion" rows="3"
              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $esEdicion ? $genero->descripcion : '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if ($esEdicion)
    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror" required>
            @foreach (\App\Enums\EstadoRegistro::cases() as $opcion)
                <option value="{{ $opcion->value }}" @selected(old('estado', $genero->estado->value) === $opcion->value)>
                    {{ $opcion->etiqueta() }}
                </option>
            @endforeach
        </select>
        <div class="form-text">No se puede desactivar un género que tenga películas activas.</div>
        @error('estado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif