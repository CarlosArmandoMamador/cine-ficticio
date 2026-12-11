<?php

namespace Database\Seeders;

use App\Exceptions\ExcepcionDeNegocio;
use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\Sala;
use App\Services\FuncionService;
use Illuminate\Database\Seeder;

class FuncionSeeder extends Seeder
{
    public function run(): void
    {
        $servicio = app(FuncionService::class);

        // [sala, película, días desde hoy, hora, precio, cancelar al crear]
        // Las fechas son relativas al día en que se ejecuta, para que nunca queden en el pasado.
        $programacion = [
            ['Sala 1', 'El Faro de Cristal', 1, '15:00', '80.00', false],
            ['Sala 1', 'Código Meridiano', 1, '17:30', '80.00', false],
            ['Sala 1', 'La Casa del Eco', 1, '20:00', '80.00', false],
            ['Sala 1', 'Tres Bodas y un Apagón', 2, '16:00', '80.00', false],
            ['Sala 1', 'Cartas desde el Puerto', 2, '18:00', '80.00', false],
            ['Sala 1', 'La Última Estación Lunar', 2, '20:30', '80.00', false],

            ['Sala 2', 'Pequeños Exploradores del Mar', 1, '16:00', '100.00', false],
            ['Sala 2', 'Misión Estelar: Despertar', 1, '18:00', '100.00', false],
            ['Sala 2', 'Código Meridiano', 1, '21:00', '100.00', false],
            ['Sala 2', 'Pequeños Exploradores del Mar', 2, '18:00', '100.00', true], // queda cancelada
            ['Sala 2', 'La Fiesta del Abuelo', 3, '17:00', '100.00', false],
            ['Sala 2', 'El Faro de Cristal', 3, '19:30', '100.00', false],

            ['Sala VIP', 'La Última Estación Lunar', 1, '19:00', '150.00', false],
            ['Sala VIP', 'Cartas desde el Puerto', 2, '19:00', '150.00', false],
            ['Sala VIP', 'Tres Bodas y un Apagón', 3, '20:00', '150.00', false],
        ];

        foreach ($programacion as [$nombreSala, $titulo, $dias, $hora, $precio, $cancelar]) {
            $sala = Sala::where('nombre', $nombreSala)->first();
            $pelicula = Pelicula::where('titulo', $titulo)->first();

            if (! $sala || ! $pelicula) {
                $this->command?->warn("Se omitió «{$titulo}» en {$nombreSala}: no existe la sala o la película.");
                continue;
            }

            $inicio = now()->startOfDay()->addDays($dias)->setTimeFromTimeString($hora);

            // Repetible: si ya hay una función (de cualquier estado) en esa sala y a esa hora, no se toca.
            if (Funcion::where('sala_id', $sala->id)->where('fecha_hora_inicio', $inicio)->exists()) {
                continue;
            }

            try {
                $funcion = $servicio->crear($pelicula->id, $sala->id, $inicio, $precio);

                if ($cancelar) {
                    $servicio->cancelar($funcion);
                }
            } catch (ExcepcionDeNegocio $e) {
                $this->command?->warn("Se omitió «{$titulo}» en {$nombreSala}: {$e->getMessage()}");
            }
        }
    }
}