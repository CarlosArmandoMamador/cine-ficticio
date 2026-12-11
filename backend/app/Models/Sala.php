<?php

namespace App\Models;

use App\Enums\EstadoRegistro;
use App\Enums\TipoSala;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sala extends Model
{
    protected $table = 'salas';

    protected $fillable = ['nombre', 'tipo', 'estado'];

    protected function casts(): array
    {
        return [
            'tipo' => TipoSala::class,
            'estado' => EstadoRegistro::class,
        ];
    }

    public function asientos(): HasMany
    {
        return $this->hasMany(Asiento::class);
    }

    public function funciones(): HasMany
    {
        return $this->hasMany(Funcion::class);
    }

    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('estado', EstadoRegistro::Activo->value);
    }

    public function estaActiva(): bool
    {
        return $this->estado === EstadoRegistro::Activo;
    }
}