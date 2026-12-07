<?php

namespace App\Models;

use App\Enums\EstadoReservacion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservacion extends Model
{
    protected $table = 'reservaciones';

    // validada_en y validada_por no se asignan en masa: los fijará BoletoService (9.7).
    protected $fillable = [
        'cliente_id',
        'nombre_comprador',
        'funcion_id',
        'codigo',
        'fecha_reservacion',
        'estado',
        'total',
        'expira_en',
    ];

    protected function casts(): array
    {
        return [
            'estado' => EstadoReservacion::class,
            'fecha_reservacion' => 'datetime',
            'expira_en' => 'datetime',
            'validada_en' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function funcion(): BelongsTo
    {
        return $this->belongsTo(Funcion::class);
    }

    public function asientos(): HasMany
    {
        return $this->hasMany(ReservacionAsiento::class);
    }

    public function validadaPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'validada_por');
    }

    /** Reservaciones que retienen asientos (D-60 B1). */
    public function scopeActivas(Builder $consulta): Builder
    {
        return $consulta->whereIn('estado', array_map(
            fn (EstadoReservacion $estado): string => $estado->value,
            EstadoReservacion::queRetienenAsientos(),
        ));
    }
}