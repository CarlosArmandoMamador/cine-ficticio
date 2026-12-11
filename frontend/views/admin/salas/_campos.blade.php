@php
    $esEdicion = isset($sala);
@endphp

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $esEdicion ? $sala->nombre : '') }}"
           class="form-control @error('nombre') is-invalid @enderror" required>
    <div class="form-text">Entre 3 y 50 caracteres. Debe ser único.</div>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="tipo" class="form-label">Tipo</label>
    <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
        <option value="">Seleccione...</option>
        @foreach ($tipos as $opcion)
            <option value="{{ $opcion->value }}"
                @selected(old('tipo', $esEdicion ? $sala->tipo->value : '') === $opcion->value)>
                {{ $opcion->etiqueta() }}
            </option>
        @endforeach
    </select>
    @error('tipo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@unless ($esEdicion)
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="filas" class="form-label">Filas</label>
            <input type="number" id="filas" name="filas" min="1" max="{{ \App\Services\SalaService::MAX_FILAS }}"
                   value="{{ old('filas') }}"
                   class="form-control @error('filas') is-invalid @enderror" required>
            <div class="form-text">De 1 a {{ \App\Services\SalaService::MAX_FILAS }}. Se nombran A, B, C...</div>
            @error('filas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="asientos_por_fila" class="form-label">Asientos por fila</label>
            <input type="number" id="asientos_por_fila" name="asientos_por_fila" min="1" max="{{ \App\Services\SalaService::MAX_ASIENTOS_POR_FILA }}"
                   value="{{ old('asientos_por_fila') }}"
                   class="form-control @error('asientos_por_fila') is-invalid @enderror" required>
            <div class="form-text">De 1 a {{ \App\Services\SalaService::MAX_ASIENTOS_POR_FILA }}.</div>
            @error('asientos_por_fila')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="alert alert-info">La distribución no se puede cambiar después de crear la sala. Podrás ajustar el tipo y el estado de cada asiento.</div>
@endunless