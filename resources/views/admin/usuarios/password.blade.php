@extends('layouts.app')

@section('titulo', 'Restablecer contraseña')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Restablecer contraseña</h1>
                <p class="text-muted mb-4">{{ $usuario->nombre }} ({{ $usuario->email }})</p>

                <form method="POST" action="{{ route('admin.usuarios.password.update', $usuario) }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="password" class="form-label">Nueva contraseña</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required autofocus>
                        <div class="form-text">Mínimo 8 caracteres.</div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Restablecer</button>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-link">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection