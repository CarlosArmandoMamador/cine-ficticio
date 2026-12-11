@extends('layouts.app')

@section('titulo', 'Nueva sala')

@section('contenido')
<h1 class="h3 mb-3">Nueva sala</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.salas.store') }}">
            @csrf
            @include('admin.salas._campos')

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.salas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection