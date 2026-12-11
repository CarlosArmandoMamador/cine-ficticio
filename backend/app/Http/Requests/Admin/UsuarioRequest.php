<?php

namespace App\Http\Requests\Admin;

use App\Enums\Rol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Sirve para crear (POST) y para editar (PUT). El rol y la contraseña solo
     * se piden al crear: el rol no se edita (D-32 E1) y la contraseña se
     * restablece en su propia pantalla (D-33 F1).
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $reglas = [
            'nombre' => ['required', 'string', 'min:3', 'max:150'],
            'email' => [
                'required', 'string', 'email', 'max:150',
                Rule::unique('usuarios', 'email')->ignore($this->route('usuario')),
            ],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9 +\-()]+$/'],
            'fecha_nacimiento' => ['nullable', 'date_format:Y-m-d', 'before:today'],
        ];

        if ($this->isMethod('POST')) {
            $reglas['rol'] = ['required', Rule::enum(Rol::class)];
            $reglas['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $reglas;
    }
}