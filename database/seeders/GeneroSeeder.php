<?php

namespace Database\Seeders;

use App\Enums\EstadoRegistro;
use App\Models\Genero;
use Illuminate\Database\Seeder;

class GeneroSeeder extends Seeder
{
    public function run(): void
    {
        $generos = [
            'Acción' => 'Persecuciones, peleas y mucha adrenalina.',
            'Animación' => 'Películas animadas para todas las edades.',
            'Aventura' => 'Viajes y descubrimientos en lugares lejanos.',
            'Ciencia ficción' => 'Futuros posibles, tecnología y exploración espacial.',
            'Comedia' => 'Historias pensadas para reír.',
            'Documental' => 'Hechos reales presentados con enfoque informativo.',
            'Drama' => 'Conflictos humanos y emocionales.',
            'Terror' => 'Suspenso, misterio y miedo.',
        ];

        foreach ($generos as $nombre => $descripcion) {
            Genero::firstOrCreate(
                ['nombre' => $nombre],
                ['descripcion' => $descripcion, 'estado' => EstadoRegistro::Activo]
            );
        }
    }
}