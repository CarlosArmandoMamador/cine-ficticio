@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Usuarios</h1>
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">Nuevo usuario</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->nombre }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ $usuario->rol->etiqueta() }}</td>
                        <td>
                            <span class="badge {{ $usuario->estaActivo() ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $usuario->estado->etiqueta() }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <a href="{{ route('admin.usuarios.password.edit', $usuario) }}" class="btn btn-sm btn-outline-secondary">Contraseña</a>

                            @if ($usuario->estaActivo())
                                @unless ($usuario->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.usuarios.desactivar', $usuario) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Desactivar</button>
                                    </form>
                                @endunless
                            @else
                                <form method="POST" action="{{ route('admin.usuarios.activar', $usuario) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">Activar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No hay usuarios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $usuarios->links() }}
</div>
@endsection