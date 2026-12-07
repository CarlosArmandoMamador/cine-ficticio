<?php

namespace App\Http\Requests\Admin;

use App\Enums\EstadoRegistro;
use App\Enums\TipoAsiento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AsientoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tipo' => ['required', Rule::enum(TipoAsiento::class)],
            'estado' => ['required', Rule::enum(EstadoRegistro::class)],
        ];
    }

    public function attributes(): array
    {
        return [
            'tipo' => 'tipo',
            'estado' => 'estado',
        ];
    }
}