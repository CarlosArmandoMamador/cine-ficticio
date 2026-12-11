<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoRegistro;
use App\Enums\Rol;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordUsuarioRequest;
use App\Http\Requests\Admin\UsuarioRequest;
use App\Models\Usuario;
use App\Services\UsuarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function __construct(private readonly UsuarioService $usuarios)
    {
    }

    public function index(): View
    {
        return view('admin.usuarios.index', [
            'usuarios' => Usuario::orderBy('nombre')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.usuarios.create', ['roles' => Rol::cases()]);
    }

    public function store(UsuarioRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $this->usuarios->crear($datos, Rol::from($datos['rol']));

        return redirect()->route('admin.usuarios.index')
            ->with('exito', 'Usuario creado correctamente.');
    }

    public function edit(Usuario $usuario): View
    {
        return view('admin.usuarios.edit', ['usuario' => $usuario->load('cliente')]);
    }

    public function update(UsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $this->usuarios->actualizar($usuario, $request->validated());

        return redirect()->route('admin.usuarios.index')
            ->with('exito', 'Usuario actualizado correctamente.');
    }

    public function activar(Request $request, Usuario $usuario): RedirectResponse
    {
        $this->usuarios->cambiarEstado($usuario, EstadoRegistro::Activo, $request->user());

        return redirect()->route('admin.usuarios.index')
            ->with('exito', 'Usuario activado correctamente.');
    }

    public function desactivar(Request $request, Usuario $usuario): RedirectResponse
    {
        $this->usuarios->cambiarEstado($usuario, EstadoRegistro::Inactivo, $request->user());

        return redirect()->route('admin.usuarios.index')
            ->with('exito', 'Usuario desactivado correctamente.');
    }

    public function editarPassword(Usuario $usuario): View
    {
        return view('admin.usuarios.password', ['usuario' => $usuario]);
    }

    public function actualizarPassword(PasswordUsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $this->usuarios->restablecerPassword($usuario, $request->validated()['password']);

        return redirect()->route('admin.usuarios.index')
            ->with('exito', 'Contraseña restablecida correctamente.');
    }
}