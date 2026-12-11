<?php

namespace App\Models;

use App\Enums\EstadoRegistro;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Genero extends Model
{
    protected $table = 'generos';

    protected $fillable = ['nombre', 'descripcion', 'estado'];

    protected function casts(): array
    {
        return ['estado' => EstadoRegistro::class];
    }

    public function peliculas(): HasMany
    {
        return $this->hasMany(Pelicula::class);
    }

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('estado', EstadoRegistro::Activo->value);
    }
}