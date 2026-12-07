@extends('layouts.app')

@section('titulo', 'Editar sala')

@section('contenido')
<h1 class="h3 mb-3">Editar sala</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.salas.update', $sala) }}">
            @csrf
            @method('PUT')
            @include('admin.salas._campos')

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('admin.salas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection 