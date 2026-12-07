<?php

namespace App\Http\Requests\Admin;

use App\Enums\TipoSala;
use App\Services\SalaService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sala = $this->route('sala');

        $reglas = [
            'nombre' => [
                'required', 'string', 'min:3', 'max:50',
                Rule::unique('salas', 'nombre')->ignore($sala),
            ],
            'tipo' => ['required', Rule::enum(TipoSala::class)],
        ];

        // La distribución solo se define al crear (D-38 A).
        if ($this->isMethod('post')) {
            $reglas['filas'] = ['required', 'integer', 'min:1', 'max:'.SalaService::MAX_FILAS];
            $reglas['asientos_por_fila'] = ['required', 'integer', 'min:1', 'max:'.SalaService::MAX_ASIENTOS_POR_FILA];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'filas.min' => 'Debe tener al menos :min fila.',
            'filas.max' => 'No puede tener más de :max filas.',
            'asientos_por_fila.min' => 'Debe tener al menos :min asiento por fila.',
            'asientos_por_fila.max' => 'No puede tener más de :max asientos por fila.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'tipo' => 'tipo',
            'filas' => 'filas',
            'asientos_por_fila' => 'asientos por fila',
        ];
    }
}