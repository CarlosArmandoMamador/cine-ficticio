<?php

namespace App\Services;

use App\Models\Funcion;
use Carbon\CarbonInterface;

/**
 * Responde una sola pregunta: ¿hay una función programada que se encime
 * con este horario en esta sala? No bloquea nada ni guarda nada; el bloqueo
 * de la sala lo hace FuncionService dentro de su transacción (D-09, D-47).
 */
class DetectorChoquesFunciones
{
    /**
     * Devuelve la primera función con la que choca, o null si el horario está libre.
     *
     * Dos horarios chocan si: inicio_nueva < fin_existente Y fin_nueva > inicio_existente.
     * Como el fin ya incluye la limpieza, una función puede empezar justo
     * cuando termina la anterior. Las canceladas no bloquean la sala.
     */
    public function buscar(
        int $salaId,
        CarbonInterface $inicio,
        CarbonInterface $fin,
        ?int $ignorarFuncionId = null,
    ): ?Funcion {
        return Funcion::query()
            ->programadas()
            ->where('sala_id', $salaId)
            ->where('fecha_hora_inicio', '<', $fin)
            ->where('fecha_hora_fin', '>', $inicio)
            ->when($ignorarFuncionId, fn ($consulta) => $consulta->where('id', '!=', $ignorarFuncionId))
            ->orderBy('fecha_hora_inicio')
            ->first();
    }
}