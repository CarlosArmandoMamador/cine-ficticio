<?php

namespace App\Http\Controllers\Auth;

use App\Enums\EstadoRegistro;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAX_INTENTOS = 5;

    private const SEGUNDOS_BLOQUEO = 60;

    public function mostrar(): View
    {
        return view('auth.login');
    }

    public function autenticar(LoginRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $clave = Str::lower($datos['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($clave, self::MAX_INTENTOS)) {
            $segundos = RateLimiter::availableIn($clave);

            throw ValidationException::withMessages([
                'email' => "Demasiados intentos. Intente de nuevo en {$segundos} segundos.",
            ]);
        }

        // Solo entran las cuentas activas (D-32 B1).
        $credenciales = [
            'email' => $datos['email'],
            'password' => $datos['password'],
            'estado' => EstadoRegistro::Activo->value,
        ];

        if (! Auth::attempt($credenciales)) {
            RateLimiter::hit($clave, self::SEGUNDOS_BLOQUEO);

            throw ValidationException::withMessages([
                'email' => 'Las credenciales no son correctas o la cuenta está desactivada.',
            ]);
        }

        RateLimiter::clear($clave);
        $request->session()->regenerate();

        return redirect()->intended(route(Auth::user()->rol->rutaInicio()));
    }

    public function cerrarSesion(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}