<?php

namespace App\Models;

use App\Enums\Clasificacion;
use App\Enums\EstadoRegistro;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelicula extends Model
{
    protected $table = 'peliculas';

    protected $fillable = [
        'genero_id', 'titulo', 'sinopsis', 'duracion',
        'clasificacion', 'fecha_estreno', 'estado',
    ];

    protected function casts(): array
    {
        return [
            'clasificacion' => Clasificacion::class,
            'estado' => EstadoRegistro::class,
            'fecha_estreno' => 'date',
        ];
    }

    public function genero(): BelongsTo
    {
        return $this->belongsTo(Genero::class);
    }

    public function funciones(): HasMany
    {
        return $this->hasMany(Funcion::class);
    }

    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('estado', EstadoRegistro::Activo->value);
    }

    public function scopeDelGenero(Builder $query, ?int $generoId): Builder
    {
        return $generoId ? $query->where('genero_id', $generoId) : $query;
    }

    public function scopeMasRecientes(Builder $query): Builder
    {
        return $query->orderByDesc('fecha_estreno')->orderBy('titulo');
    }
}