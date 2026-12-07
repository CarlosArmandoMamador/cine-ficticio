<?php

namespace App\Exceptions;

use App\Models\Funcion;

/**
 * Se lanza cuando el horario pedido se encima con otra función
 * programada en la misma sala (RF-03).
 */
class ChoqueDeFunciones extends ExcepcionDeNegocio
{
    public static function con(Funcion $existente): self
    {
        $existente->loadMissing('pelicula');

        return new self(sprintf(
            'La sala ya tiene programada «%s» del %s al %s (el horario incluye la limpieza).',
            $existente->pelicula->titulo,
            $existente->fecha_hora_inicio->format('d/m/Y H:i'),
            $existente->fecha_hora_fin->format('d/m/Y H:i'),
        ));
    }
}