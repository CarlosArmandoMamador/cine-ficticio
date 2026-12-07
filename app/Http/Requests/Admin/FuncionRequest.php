<?php

namespace App\Http\Requests\Admin;

use App\Models\Funcion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class FuncionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Funcion|null $funcion */
        $funcion = $this->route('funcion');

        $reglasInicio = ['required', 'date_format:Y-m-d\TH:i'];

        // La hora debe ser futura (D-48). Si la función ya inició, el servicio explica
        // por qué no se puede editar, en lugar de un mensaje confuso sobre la fecha.
        if (! $funcion?->haIniciado()) {
            $reglasInicio[] = 'after:now';
        }

        return [
            'pelicula_id' => ['required', 'integer', 'exists:peliculas,id'],
            'sala_id' => ['required', 'integer', 'exists:salas,id'],
            'fecha_hora_inicio' => $reglasInicio,
            'precio' => ['required', 'numeric', 'min:0.01', 'max:1000', 'decimal:0,2'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_hora_inicio.after' => 'La función debe programarse en una fecha y hora futura.',
            'precio.decimal' => 'El precio debe tener como máximo 2 decimales.',
        ];
    }

    public function attributes(): array
    {
        return [
            'pelicula_id' => 'película',
            'sala_id' => 'sala',
            'fecha_hora_inicio' => 'fecha y hora de inicio',
            'precio' => 'precio',
        ];
    }

    /**
     * Fecha y hora de inicio ya convertida. El "!" pone en cero los segundos;
     * sin él, PHP rellenaría los segundos con los del momento actual.
     */
    public function inicio(): Carbon
    {
        return Carbon::createFromFormat('!Y-m-d\TH:i', $this->validated('fecha_hora_inicio'));
    }
}