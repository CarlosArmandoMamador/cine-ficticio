<?php

namespace App\Models;

use App\Enums\EstadoFuncion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Funcion extends Model
{
    // Laravel pluralizaría "Funcion" como "funcions"; la tabla real es "funciones".
    protected $table = 'funciones';

    protected $fillable = [
        'pelicula_id', 'sala_id', 'fecha_hora_inicio',
        'fecha_hora_fin', 'precio', 'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora_inicio' => 'datetime',
            'fecha_hora_fin' => 'datetime',
            'precio' => 'decimal:2',
            'estado' => EstadoFuncion::class,
        ];
    }

    public function pelicula(): BelongsTo
    {
        return $this->belongsTo(Pelicula::class);
    }

    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }

        public function reservaciones(): HasMany
    {
        return $this->hasMany(Reservacion::class);
    }

    public function scopeProgramadas(Builder $query): Builder
    {
        return $query->where('estado', EstadoFuncion::Programada->value);
    }

    public function scopeFuturas(Builder $query): Builder
    {
        return $query->where('fecha_hora_inicio', '>', now());
    }

    /**
     * Funciones que un cliente o un empleado puede consultar (D-55):
     * programadas, futuras, de película activa y de sala activa.
     */
    public function scopeConsultables(Builder $query): Builder
    {
        return $query->programadas()
            ->futuras()
            ->whereHas('pelicula', fn (Builder $pelicula) => $pelicula->activas())
            ->whereHas('sala', fn (Builder $sala) => $sala->activas());
    }

    public function estaCancelada(): bool
    {
        return $this->estado === EstadoFuncion::Cancelada;
    }

     public function haIniciado(): bool
    {
        return $this->fecha_hora_inicio->lte(now());
    }

    /**
     * Solo una función programada que aún no empieza admite cambios (D-51, D-52).
     */
    public function esModificable(): bool
    {
        return ! $this->estaCancelada() && ! $this->haIniciado();
    }

    public function situacion(): string
    {
        if ($this->estaCancelada()) {
            return 'Cancelada';
        }

        if (now()->lt($this->fecha_hora_inicio)) {
            return 'Programada';
        }

        return now()->lt($this->fecha_hora_fin) ? 'En curso' : 'Finalizada';
    }
}