<?php

namespace App\Services;

use App\Enums\EstadoRegistro;
use App\Enums\TipoAsiento;
use App\Enums\TipoSala;
use App\Exceptions\DesactivacionNoPermitida;
use App\Models\Asiento;
use App\Models\Sala;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SalaService
{
    public const MAX_FILAS = 26;

    public const MAX_ASIENTOS_POR_FILA = 30;

    /**
     * Crea la sala y todos sus asientos en una sola transacción (D-36 C).
     * Filas con letras A, B, C... y asientos numerados desde 1 (D-37 A).
     * Si algo falla, no queda una sala a medias.
     */
    public function crear(string $nombre, TipoSala $tipo, int $filas, int $asientosPorFila): Sala
    {
        if ($filas < 1 || $filas > self::MAX_FILAS
            || $asientosPorFila < 1 || $asientosPorFila > self::MAX_ASIENTOS_POR_FILA) {
            throw new InvalidArgumentException('La distribución de la sala está fuera de los límites permitidos.');
        }

        return DB::transaction(function () use ($nombre, $tipo, $filas, $asientosPorFila): Sala {
            $sala = Sala::create([
                'nombre' => $nombre,
                'tipo' => $tipo,
                'estado' => EstadoRegistro::Activo,
            ]);

            $this->generarAsientos($sala, $filas, $asientosPorFila);

            return $sala;
        });
    }

    /**
     * Edita nombre y tipo. Los asientos no cambian (D-38 A).
     */
    public function actualizar(Sala $sala, string $nombre, TipoSala $tipo): Sala
    {
        $sala->update([
            'nombre' => $nombre,
            'tipo' => $tipo,
        ]);

        return $sala->refresh();
    }

    /**
     * Activa o desactiva la sala. Nunca se borra (D-40 B).
     * Al desactivar, la sala no debe tener funciones futuras programadas (D-54).
     * Se bloquea la fila de la sala, igual que hace FuncionService al programar,
     * para que no se programe una función a la vez que se desactiva la sala.
     */
    public function cambiarEstado(Sala $sala, EstadoRegistro $nuevoEstado): Sala
    {
        return DB::transaction(function () use ($sala, $nuevoEstado): Sala {
            if ($nuevoEstado === EstadoRegistro::Inactivo) {
                Sala::whereKey($sala->id)->lockForUpdate()->firstOrFail();

                if ($sala->funciones()->programadas()->futuras()->exists()) {
                    throw DesactivacionNoPermitida::salaConFuncionesFuturas();
                }
            }

            $sala->update(['estado' => $nuevoEstado]);

            return $sala->refresh();
        });
    }

    /**
     * Un asiento solo cambia de tipo y de estado (D-38 A).
     * PENDIENTE (D-41): en 9.6 se agrega la regla D-15 al desactivar un asiento.
     */
    public function actualizarAsiento(Asiento $asiento, TipoAsiento $tipo, EstadoRegistro $estado): Asiento
    {
        $asiento->update([
            'tipo' => $tipo,
            'estado' => $estado,
        ]);

        return $asiento->refresh();
    }

    private function generarAsientos(Sala $sala, int $filas, int $asientosPorFila): void
    {
        $ahora = now();
        $registros = [];

        for ($f = 0; $f < $filas; $f++) {
            $letra = chr(ord('A') + $f);

            for ($n = 1; $n <= $asientosPorFila; $n++) {
                $registros[] = [
                    'sala_id' => $sala->id,
                    'fila' => $letra,
                    'numero' => $n,
                    'tipo' => TipoAsiento::Estandar->value,
                    'estado' => EstadoRegistro::Activo->value,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ];
            }
        }

        Asiento::insert($registros);
    }
}