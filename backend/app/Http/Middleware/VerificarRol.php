<?php

namespace App\Http\Middleware;

use App\Enums\Rol;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    /**
     * Uso en rutas: rol:administrador  o  rol:empleado,administrador
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if ($usuario === null) {
            return redirect()->route('login');
        }

        // Una cuenta desactivada mientras tenía la sesión abierta pierde el acceso.
        if (! $usuario->estaActivo()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Su cuenta está desactivada.');
        }

        $permitidos = array_map(fn (string $rol): Rol => Rol::from($rol), $roles);

        abort_unless($usuario->tieneRol(...$permitidos), 403);

        return $next($request);
    }
}