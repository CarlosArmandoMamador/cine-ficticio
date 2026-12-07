<?php

namespace App\Models;

use App\Enums\EstadoRegistro;
use App\Enums\Rol;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';

    // No hay "recordarme" (D-32 B1): se desactiva el token de recuerdo.
    protected $rememberTokenName = '';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol',
        'estado',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'rol' => Rol::class,
            'estado' => EstadoRegistro::class,
        ];
    }

    public function cliente(): HasOne
    {
        return $this->hasOne(Cliente::class);
    }

    public function estaActivo(): bool
    {
        return $this->estado === EstadoRegistro::Activo;
    }

    public function tieneRol(Rol ...$roles): bool
    {
        return in_array($this->rol, $roles, true);
    }
}