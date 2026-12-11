<?php

namespace App\Exceptions;

/**
 * Se lanza cuando se intenta programar una función con una sala
 * o una película inactiva (RF-07 y RF-08).
 */
class ProgramacionNoPermitida extends ExcepcionDeNegocio
{
    public static function salaInactiva(): self
    {
        return new self('No se puede programar una función en una sala inactiva.');
    }

    public static function peliculaInactiva(): self
    {
        return new self('No se puede programar una función con una película inactiva.');
    }
}