<?php

namespace App\Services;

use App\Enums\EstadoFuncion;
use App\Enums\EstadoRegistro;
use App\Exceptions\ChoqueDeFunciones;
use App\Exceptions\FuncionNoModificable;
use App\Exceptions\ProgramacionNoPermitida;
use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\Sala;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class FuncionService
{
    public function __construct(
        private readonly DetectorChoquesFunciones $detector,
    ) {
    }

    /**
     * Programa una función. Todo ocurre en una transacción que bloquea la sala,
     * así dos administradores no pueden programar a la vez en la misma sala (D-09, D-47).
     */
    public function crear(int $peliculaId, int $salaId, CarbonInterface $inicio, string $precio): Funcion
    {
        return DB::transaction(function () use ($peliculaId, $salaId, $inicio, $precio): Funcion {
            $sala = Sala::whereKey($salaId)->lockForUpdate()->firstOrFail();
            $pelicula = Pelicula::findOrFail($peliculaId);

            if (! $sala->estaActiva()) {
                throw ProgramacionNoPermitida::salaInactiva();
            }

            if ($pelicula->estado !== EstadoRegistro::Activo) {
                throw ProgramacionNoPermitida::peliculaInactiva();
            }

            $fin = $this->calcularFin($inicio, $pelicula);
            $this->exigirSinChoques($sala->id, $inicio, $fin);

            return Funcion::create([
                'pelicula_id' => $pelicula->id,
                'sala_id' => $sala->id,
                'fecha_hora_inicio' => $inicio,
                'fecha_hora_fin' => $fin,
                'precio' => $precio,
                'estado' => EstadoFuncion::Programada,
            ]);
        });
    }

    /**
     * Edita una función programada que aún no ha iniciado (D-51).
     * El fin se recalcula con la duración actual de la película elegida.
     * PENDIENTE (D-51): en 9.6, si la función tiene reservaciones activas,
     * no se podrán cambiar sala, película ni horario (D-15); el precio siempre se puede.
     */
    public function actualizar(
        Funcion $funcion,
        int $peliculaId,
        int $salaId,
        CarbonInterface $inicio,
        string $precio,
    ): Funcion {
        return DB::transaction(function () use ($funcion, $peliculaId, $salaId, $inicio, $precio): Funcion {
            $funcion = Funcion::whereKey($funcion->id)->lockForUpdate()->firstOrFail();
            $this->exigirModificable($funcion);

            $sala = Sala::whereKey($salaId)->lockForUpdate()->firstOrFail();
            $pelicula = Pelicula::findOrFail($peliculaId);

            // RF-07 y RF-08 aplican a lo que se elige ahora; si no cambió, no se revisa de nuevo.
            if ((int) $funcion->sala_id !== $sala->id && ! $sala->estaActiva()) {
                throw ProgramacionNoPermitida::salaInactiva();
            }

            if ((int) $funcion->pelicula_id !== $pelicula->id && $pelicula->estado !== EstadoRegistro::Activo) {
                throw ProgramacionNoPermitida::peliculaInactiva();
            }

            $fin = $this->calcularFin($inicio, $pelicula);
            $this->exigirSinChoques($sala->id, $inicio, $fin, $funcion->id);

            $funcion->update([
                'pelicula_id' => $pelicula->id,
                'sala_id' => $sala->id,
                'fecha_hora_inicio' => $inicio,
                'fecha_hora_fin' => $fin,
                'precio' => $precio,
            ]);

            return $funcion->refresh();
        });
    }

    /**
     * Cancela una función programada que aún no empieza. Es irreversible (D-52, D-26).
     * PENDIENTE (D-52): en 9.6 y 9.7 se agrega aquí la cancelación de las reservaciones
     * activas de la función y el reembolso de sus pagos aprobados (D-15).
     */
    public function cancelar(Funcion $funcion): Funcion
    {
        return DB::transaction(function () use ($funcion): Funcion {
            $funcion = Funcion::whereKey($funcion->id)->lockForUpdate()->firstOrFail();

            if (! $funcion->estado->puedePasarA(EstadoFuncion::Cancelada)) {
                throw FuncionNoModificable::cancelada();
            }

            if ($funcion->haIniciado()) {
                throw FuncionNoModificable::yaIniciada();
            }

            $funcion->update(['estado' => EstadoFuncion::Cancelada]);

            return $funcion->refresh();
        });
    }

    /**
     * Fin = inicio + duración de la película + limpieza (RF-04, RF-05, D-45).
     */
    private function calcularFin(CarbonInterface $inicio, Pelicula $pelicula): CarbonInterface
    {
        $limpieza = (int) config('cine.limpieza_minutos');

        return $inicio->copy()->addMinutes($pelicula->duracion + $limpieza);
    }

    private function exigirSinChoques(int $salaId, CarbonInterface $inicio, CarbonInterface $fin, ?int $ignorarFuncionId = null): void
    {
        $choque = $this->detector->buscar($salaId, $inicio, $fin, $ignorarFuncionId);

        if ($choque !== null) {
            throw ChoqueDeFunciones::con($choque);
        }
    }

    private function exigirModificable(Funcion $funcion): void
    {
        if ($funcion->estaCancelada()) {
            throw FuncionNoModificable::cancelada();
        }

        if ($funcion->haIniciado()) {
            throw FuncionNoModificable::yaIniciada();
        }
    }
}