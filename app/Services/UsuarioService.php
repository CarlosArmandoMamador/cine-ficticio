<?php

namespace App\Services;

use App\Enums\EstadoRegistro;
use App\Enums\Rol;
use App\Exceptions\DesactivacionNoPermitida;
use App\Models\Cliente;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

class UsuarioService
{
    /**
     * Crea la cuenta y, si el rol es cliente, su perfil, en una sola transacción.
     * El rol lo decide quien llama al servicio, nunca el formulario (D-33 C1).
     *
     * @param  array{nombre: string, email: string, password: string, telefono?: ?string, fecha_nacimiento?: ?string}  $datos
     */
    public function crear(array $datos, Rol $rol): Usuario
    {
        return DB::transaction(function () use ($datos, $rol): Usuario {
            $usuario = Usuario::create([
                'nombre' => $datos['nombre'],
                'email' => $datos['email'],
                'password' => $datos['password'],
                'rol' => $rol,
                'estado' => EstadoRegistro::Activo,
            ]);

            if ($rol === Rol::Cliente) {
                Cliente::create([
                    'usuario_id' => $usuario->id,
                    'telefono' => $datos['telefono'] ?? null,
                    'fecha_nacimiento' => $datos['fecha_nacimiento'] ?? null,
                ]);
            }

            return $usuario;
        });
    }

    /**
     * Edita nombre y correo; si el usuario es cliente, también los datos de su perfil.
     * El rol no se edita (D-32 E1).
     *
     * @param  array{nombre: string, email: string, telefono?: ?string, fecha_nacimiento?: ?string}  $datos
     */
    public function actualizar(Usuario $usuario, array $datos): Usuario
    {
        return DB::transaction(function () use ($usuario, $datos): Usuario {
            $usuario->update([
                'nombre' => $datos['nombre'],
                'email' => $datos['email'],
            ]);

            if ($usuario->rol === Rol::Cliente) {
                Cliente::updateOrCreate(
                    ['usuario_id' => $usuario->id],
                    [
                        'telefono' => $datos['telefono'] ?? null,
                        'fecha_nacimiento' => $datos['fecha_nacimiento'] ?? null,
                    ],
                );
            }

            return $usuario->refresh();
        });
    }

    /**
     * Activa o desactiva una cuenta. Nunca se borran usuarios.
     * Protecciones: nadie se desactiva a sí mismo y no puede quedar el sistema
     * sin administradores activos (D-32 E).
     */
    public function cambiarEstado(Usuario $usuario, EstadoRegistro $nuevoEstado, Usuario $actor): Usuario
    {
        return DB::transaction(function () use ($usuario, $nuevoEstado, $actor): Usuario {
            if ($nuevoEstado === EstadoRegistro::Inactivo) {
                if ($usuario->is($actor)) {
                    throw DesactivacionNoPermitida::aSiMismo();
                }

                if ($usuario->rol === Rol::Administrador) {
                    // Se bloquean las filas para que dos administradores que se
                    // desactivan entre sí al mismo tiempo no dejen el sistema sin ninguno.
                    $activos = Usuario::where('rol', Rol::Administrador->value)
                        ->where('estado', EstadoRegistro::Activo->value)
                        ->lockForUpdate()
                        ->pluck('id');

                    if ($activos->count() <= 1) {
                        throw DesactivacionNoPermitida::ultimoAdministrador();
                    }
                }
            }

            $usuario->update(['estado' => $nuevoEstado]);

            return $usuario->refresh();
        });
    }

    public function restablecerPassword(Usuario $usuario, string $password): void
    {
        $usuario->update(['password' => $password]);
    }
}