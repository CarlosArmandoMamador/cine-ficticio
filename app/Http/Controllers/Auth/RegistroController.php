<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Rol;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegistroRequest;
use App\Services\UsuarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegistroController extends Controller
{
    public function mostrar(): View
    {
        return view('auth.registro');
    }

    public function registrar(RegistroRequest $request, UsuarioService $usuarios): RedirectResponse
    {
        $usuario = $usuarios->crear($request->validated(), Rol::Cliente);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('cliente.inicio')
            ->with('exito', 'Cuenta creada correctamente. ¡Bienvenido!');
    }
}