@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Editar usuario</h1>

                <form method="POST" action="{{ route('admin.usuarios.update', $usuario) }}" novalidate>
                    @csrf
                    @method('PUT')

                    @include('admin.usuarios._campos', ['usuario' => $usuario])

                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-link">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection