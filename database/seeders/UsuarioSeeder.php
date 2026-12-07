<?php

namespace Database\Seeders;

use App\Enums\EstadoRegistro;
use App\Enums\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    /**
     * Crea el primer administrador con los datos del .env (D-32 F1).
     */
    public function run(): void
    {
        $email = config('cine.admin_inicial.email');
        $password = config('cine.admin_inicial.password');

        if (blank($email) || blank($password)) {
            $this->command->warn('Defina ADMIN_EMAIL y ADMIN_PASSWORD en el .env para crear el administrador.');

            return;
        }

        Usuario::firstOrCreate(
            ['email' => $email],
            [
                'nombre' => config('cine.admin_inicial.nombre'),
                'password' => $password,
                'rol' => Rol::Administrador,
                'estado' => EstadoRegistro::Activo,
            ],
        );
    }
}