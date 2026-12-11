@extends('layouts.app')

@section('titulo', 'Editar función')

@section('contenido')
<h1 class="h3 mb-3">Editar función</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.funciones.update', $funcion) }}">
            @csrf
            @method('PUT')
            @include('admin.funciones._campos')

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a href="{{ route('admin.funciones.index') }}" class="btn btn-outline-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection