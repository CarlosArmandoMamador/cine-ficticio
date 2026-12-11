@extends('layouts.app')

@section('titulo', 'Programar función')

@section('contenido')
<h1 class="h3 mb-3">Programar función</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.funciones.store') }}">
            @csrf
            @include('admin.funciones._campos')

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('admin.funciones.index') }}" class="btn btn-outline-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection