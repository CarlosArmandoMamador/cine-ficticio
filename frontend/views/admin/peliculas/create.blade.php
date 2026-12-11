@extends('layouts.app')

@section('titulo', 'Nueva película')

@section('contenido')
<h1 class="h3 mb-3">Nueva película</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.peliculas.store') }}">
            @csrf
            @include('admin.peliculas._campos')

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.peliculas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
