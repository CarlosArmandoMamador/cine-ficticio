@php
    $esEdicion = isset($pelicula);
@endphp

<div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $esEdicion ? $pelicula->titulo : '') }}"
           class="form-control @error('titulo') is-invalid @enderror" required>
    @error('titulo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="genero_id" class="form-label">Género</label>
    <select id="genero_id" name="genero_id" class="form-select @error('genero_id') is-invalid @enderror" required>
        <option value="">Seleccione...</option>
        @foreach ($generos as $generoOpcion)
            <option value="{{ $generoOpcion->id }}"
                @selected((string) old('genero_id', $esEdicion ? $pelicula->genero_id : '') === (string) $generoOpcion->id)>
                {{ $generoOpcion->nombre }}
            </option>
        @endforeach
    </select>
    <div class="form-text">Solo se muestran géneros activos.</div>
    @error('genero_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="sinopsis" class="form-label">Sinopsis</label>
    <textarea id="sinopsis" name="sinopsis" rows="4"
              class="form-control @error('sinopsis') is-invalid @enderror" required>{{ old('sinopsis', $esEdicion ? $pelicula->sinopsis : '') }}</textarea>
    <div class="form-text">Entre 10 y 2000 caracteres.</div>
    @error('sinopsis')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="duracion" class="form-label">Duración (minutos)</label>
        <input type="number" id="duracion" name="duracion" min="30" max="300"
               value="{{ old('duracion', $esEdicion ? $pelicula->duracion : '') }}"
               class="form-control @error('duracion') is-invalid @enderror" required>
        @error('duracion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="clasificacion" class="form-label">Clasificación</label>
        <select id="clasificacion" name="clasificacion" class="form-select @error('clasificacion') is-invalid @enderror" required>
            <option value="">Seleccione...</option>
            @foreach (\App\Enums\Clasificacion::cases() as $opcion)
                <option value="{{ $opcion->value }}"
                    @selected(old('clasificacion', $esEdicion ? $pelicula->clasificacion->value : '') === $opcion->value)>
                    {{ $opcion->etiqueta() }}
                </option>
            @endforeach
        </select>
        @error('clasificacion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="fecha_estreno" class="form-label">Fecha de estreno</label>
        <input type="date" id="fecha_estreno" name="fecha_estreno"
               value="{{ old('fecha_estreno', $esEdicion ? $pelicula->fecha_estreno->format('Y-m-d') : '') }}"
               class="form-control @error('fecha_estreno') is-invalid @enderror" required>
        @error('fecha_estreno')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@if ($esEdicion)
    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror" required>
            @foreach (\App\Enums\EstadoRegistro::cases() as $opcion)
                <option value="{{ $opcion->value }}"
                    @selected(old('estado', $pelicula->estado->value) === $opcion->value)>
                    {{ $opcion->etiqueta() }}
                </option>
            @endforeach
        </select>
        @error('estado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif