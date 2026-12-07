<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        return $usuario === null
            ? redirect()->route('login')
            : redirect()->route($usuario->rol->rutaInicio());
    }
}