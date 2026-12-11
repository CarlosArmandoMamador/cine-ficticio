@extends('layouts.app')

@section('titulo', 'Editar película')

@section('contenido')
<h1 class="h3 mb-3">Editar película</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.peliculas.update', $pelicula) }}">
            @csrf
            @method('PUT')
            @include('admin.peliculas._campos')

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('admin.peliculas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection