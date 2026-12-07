@php
    $esEdicion = isset($usuario);
    $esCliente = $esEdicion && $usuario->rol === \App\Enums\Rol::Cliente;
    $cliente = $esCliente ? $usuario->cliente : null;
@endphp

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $esEdicion ? $usuario->nombre : '') }}"
           class="form-control @error('nombre') is-invalid @enderror" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Correo electrónico</label>
    <input type="email" id="email" name="email" value="{{ old('email', $esEdicion ? $usuario->email : '') }}"
           class="form-control @error('email') is-invalid @enderror" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if ($esEdicion)
    <div class="mb-3">
        <label class="form-label">Rol</label>
        <input type="text" class="form-control" value="{{ $usuario->rol->etiqueta() }}" disabled>
        <div class="form-text">El rol no se puede cambiar. Para otro rol, cree una cuenta nueva y desactive esta.</div>
    </div>
@else
    <div class="mb-3">
        <label for="rol" class="form-label">Rol</label>
        <select id="rol" name="rol" class="form-select @error('rol') is-invalid @enderror" required>
            <option value="">Seleccione...</option>
            @foreach ($roles as $rolOpcion)
                <option value="{{ $rolOpcion->value }}" @selected(old('rol') === $rolOpcion->value)>
                    {{ $rolOpcion->etiqueta() }}
                </option>
            @endforeach
        </select>
        @error('rol')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror" required>
        <div class="form-text">Mínimo 8 caracteres.</div>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
    </div>
@endif

@if (! $esEdicion || $esCliente)
    <div class="mb-3">
        <label for="telefono" class="form-label">Teléfono (opcional)</label>
        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente?->telefono) }}"
               class="form-control @error('telefono') is-invalid @enderror">
        @if (! $esEdicion)
            <div class="form-text">Solo se guarda si el rol es Cliente.</div>
        @endif
        @error('telefono')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento (opcional)</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento"
               value="{{ old('fecha_nacimiento', $cliente?->fecha_nacimiento?->format('Y-m-d')) }}"
               class="form-control @error('fecha_nacimiento') is-invalid @enderror">
        @error('fecha_nacimiento')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif