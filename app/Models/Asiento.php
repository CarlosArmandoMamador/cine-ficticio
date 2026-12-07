<?php

namespace App\Models;

use App\Enums\EstadoRegistro;
use App\Enums\TipoAsiento;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Asiento extends Model
{
    protected $table = 'asientos';

    protected $fillable = ['sala_id', 'fila', 'numero', 'tipo', 'estado'];

    protected function casts(): array
    {
        return [
            'tipo' => TipoAsiento::class,
            'estado' => EstadoRegistro::class,
        ];
    }

    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('estado', EstadoRegistro::Activo->value);
    }

    public function estaActivo(): bool
    {
        return $this->estado === EstadoRegistro::Activo;
    }

    public function codigo(): string
    {
        return $this->fila.$this->numero;
    }
}
