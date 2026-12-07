@extends('layouts.app')

@section('titulo', 'Nuevo usuario')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Nuevo usuario</h1>

                <form method="POST" action="{{ route('admin.usuarios.store') }}" novalidate>
                    @csrf

                    @include('admin.usuarios._campos')

                    <button type="submit" class="btn btn-primary">Crear usuario</button>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-link">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection