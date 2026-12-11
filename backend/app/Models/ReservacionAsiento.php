<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservacionAsiento extends Model
{
    protected $table = 'reservacion_asientos';

    // "activo" es 1 mientras el asiento está retenido y NULL al liberarse (D-02).
    // Nunca se guarda 0, y por eso no lleva cast: un cast booleano podría
    // convertir el NULL en 0 y romper el índice único.
    protected $fillable = [
        'reservacion_id',
        'funcion_id',
        'asiento_id',
        'precio',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
        ];
    }

    public function reservacion(): BelongsTo
    {
        return $this->belongsTo(Reservacion::class);
    }

    public function funcion(): BelongsTo
    {
        return $this->belongsTo(Funcion::class);
    }

    public function asiento(): BelongsTo
    {
        return $this->belongsTo(Asiento::class);
    }

    /** Filas que retienen el asiento (activo = 1); las liberadas tienen NULL. */
    public function scopeRetenidos(Builder $consulta): Builder
    {
        return $consulta->where('activo', 1);
    }
}