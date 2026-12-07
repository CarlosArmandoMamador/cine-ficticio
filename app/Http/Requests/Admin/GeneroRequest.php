<?php

namespace App\Http\Requests\Admin;

use App\Enums\EstadoRegistro;
use App\Models\Genero;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GeneroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Al crear, si no viene estado, queda activo (D-34).
        if ($this->isMethod('post') && ! $this->filled('estado')) {
            $this->merge(['estado' => EstadoRegistro::Activo->value]);
        }
    }

    public function rules(): array
    {
        /** @var Genero|null $genero */
        $genero = $this->route('genero');

        return [
            'nombre' => [
                'required', 'string', 'min:3', 'max:80',
                Rule::unique('generos', 'nombre')->ignore($genero),
            ],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'estado' => [
                'bail',
                'required',
                Rule::enum(EstadoRegistro::class),
                function (string $attribute, mixed $value, Closure $fail) use ($genero) {
                    if ($value === EstadoRegistro::Inactivo->value
                        && $genero?->peliculas()->activas()->exists()) {
                        $fail('No se puede desactivar el género porque tiene películas activas.');
                    }
                },
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'estado' => 'estado',
        ];
    }
}