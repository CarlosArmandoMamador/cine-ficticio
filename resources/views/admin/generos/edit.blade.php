@extends('layouts.app')

@section('titulo', 'Editar género')

@section('contenido')
<h1 class="h3 mb-3">Editar género</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.generos.update', $genero) }}">
            @csrf
            @method('PUT')
            @include('admin.generos._campos')

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('admin.generos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
