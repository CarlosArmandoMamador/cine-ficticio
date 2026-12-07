<?php

namespace Database\Seeders;

use App\Enums\TipoAsiento;
use App\Enums\TipoSala;
use App\Models\Sala;
use App\Services\SalaService;
use Illuminate\Database\Seeder;

class SalaSeeder extends Seeder
{
    public function run(): void
    {
        $servicio = app(SalaService::class);

        $salas = [
            ['nombre' => 'Sala 1', 'tipo' => TipoSala::DosD, 'filas' => 8, 'por_fila' => 10],
            ['nombre' => 'Sala 2', 'tipo' => TipoSala::TresD, 'filas' => 6, 'por_fila' => 8],
            ['nombre' => 'Sala VIP', 'tipo' => TipoSala::Vip, 'filas' => 4, 'por_fila' => 6],
        ];

        foreach ($salas as $datos) {
            // Repetible: si la sala ya existe, no se toca ni se duplica.
            if (Sala::where('nombre', $datos['nombre'])->exists()) {
                continue;
            }

            $sala = $servicio->crear($datos['nombre'], $datos['tipo'], $datos['filas'], $datos['por_fila']);

            if ($datos['tipo'] === TipoSala::Vip) {
                // Las dos últimas filas son preferentes y el asiento A1 es accesible.
                $sala->asientos()->whereIn('fila', ['C', 'D'])->update(['tipo' => TipoAsiento::Preferente->value]);
                $sala->asientos()->where('fila', 'A')->where('numero', 1)->update(['tipo' => TipoAsiento::Accesible->value]);
            }
        }
    }
}