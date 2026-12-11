@php
    $esEdicion = isset($funcion);
    $inicioActual = old('fecha_hora_inicio', $esEdicion ? $funcion->fecha_hora_inicio->format('Y-m-d\TH:i') : '');
@endphp

<div class="mb-3">
    <label for="pelicula_id" class="form-label">Película</label>
    <select id="pelicula_id" name="pelicula_id" class="form-select @error('pelicula_id') is-invalid @enderror" required>
        <option value="">Seleccione...</option>
        @foreach ($peliculas as $opcion)
            <option value="{{ $opcion->id }}"
                @selected((string) old('pelicula_id', $esEdicion ? $funcion->pelicula_id : '') === (string) $opcion->id)>
                {{ $opcion->titulo }} ({{ $opcion->duracion }} min){{ $opcion->estado === \App\Enums\EstadoRegistro::Activo ? '' : ' · inactiva' }}
            </option>
        @endforeach
    </select>
    <div class="form-text">Solo se pueden programar películas activas.</div>
    @error('pelicula_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="sala_id" class="form-label">Sala</label>
    <select id="sala_id" name="sala_id" class="form-select @error('sala_id') is-invalid @enderror" required>
        <option value="">Seleccione...</option>
        @foreach ($salas as $opcion)
            <option value="{{ $opcion->id }}"
                @selected((string) old('sala_id', $esEdicion ? $funcion->sala_id : '') === (string) $opcion->id)>
                {{ $opcion->nombre }} ({{ $opcion->tipo->etiqueta() }}){{ $opcion->estaActiva() ? '' : ' · inactiva' }}
            </option>
        @endforeach
    </select>
    <div class="form-text">Solo se pueden programar funciones en salas activas.</div>
    @error('sala_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="fecha_hora_inicio" class="form-label">Fecha y hora de inicio</label>
        <input type="datetime-local" id="fecha_hora_inicio" name="fecha_hora_inicio" value="{{ $inicioActual }}"
               class="form-control @error('fecha_hora_inicio') is-invalid @enderror" required>
        <div class="form-text">
            La hora de fin se calcula sola: duración de la película + {{ config('cine.limpieza_minutos') }} minutos de limpieza.
        </div>
        @error('fecha_hora_inicio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="precio" class="form-label">Precio por asiento</label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" id="precio" name="precio" step="0.01" min="0.01" max="1000"
                   value="{{ old('precio', $esEdicion ? $funcion->precio : '') }}"
                   class="form-control @error('precio') is-invalid @enderror" required>
            @error('precio')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-text">Mayor que 0 y hasta 1,000.00, con dos decimales como máximo.</div>
    </div>
</div>