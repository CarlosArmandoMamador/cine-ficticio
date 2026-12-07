<?php

namespace App\Http\Requests\Admin;

use App\Enums\Clasificacion;
use App\Enums\EstadoRegistro;
use App\Exceptions\DesactivacionNoPermitida;
use App\Models\Pelicula;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PeliculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->isMethod('post') && ! $this->filled('estado')) {
            $this->merge(['estado' => EstadoRegistro::Activo->value]);
        }
    }

    public function rules(): array
    {
        /** @var Pelicula|null $pelicula */
        $pelicula = $this->route('pelicula');

        return [
            'genero_id' => [
                'required', 'integer',
                Rule::exists('generos', 'id')->where('estado', EstadoRegistro::Activo->value),
            ],
            'titulo' => ['required', 'string', 'max:150'],
            'sinopsis' => ['required', 'string', 'min:10', 'max:2000'],
            'duracion' => ['required', 'integer', 'min:30', 'max:300'],
            'clasificacion' => ['required', Rule::enum(Clasificacion::class)],
            'fecha_estreno' => ['required', 'date_format:Y-m-d'],
            'estado' => [
                'bail',
                'required',
                Rule::enum(EstadoRegistro::class),
                // D-53: no se desactiva una película con funciones futuras programadas.
                function (string $attribute, mixed $value, Closure $fail) use ($pelicula) {
                    if ($value === EstadoRegistro::Inactivo->value
                        && $pelicula?->funciones()->programadas()->futuras()->exists()) {
                        $fail(DesactivacionNoPermitida::peliculaConFuncionesFuturas()->getMessage());
                    }
                },
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'genero_id' => 'género',
            'titulo' => 'título',
            'sinopsis' => 'sinopsis',
            'duracion' => 'duración',
            'clasificacion' => 'clasificación',
            'fecha_estreno' => 'fecha de estreno',
            'estado' => 'estado',
        ];
    }
}