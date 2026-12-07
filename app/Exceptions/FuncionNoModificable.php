<?php

namespace App\Exceptions;

/**
 * Se lanza cuando se intenta editar o cancelar una función que ya no admite cambios.
 */
class FuncionNoModificable extends ExcepcionDeNegocio
{
    public static function cancelada(): self
    {
        return new self('La función está cancelada y no admite cambios.');
    }

    public static function yaIniciada(): self
    {
        return new self('La función ya inició y no se puede modificar ni cancelar.');
    }

     public function esModificable(): bool
    {
        return ! $this->estaCancelada() && ! $this->haIniciado();
    }
}