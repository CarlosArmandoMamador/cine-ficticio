<?php

namespace App\Exceptions;

class DesactivacionNoPermitida extends ExcepcionDeNegocio
{
    public static function aSiMismo(): self
    {
        return new self('No puede desactivar su propia cuenta.');
    }

    public static function ultimoAdministrador(): self
    {
        return new self('No se puede desactivar al último administrador activo.');
    }

    public static function salaConFuncionesFuturas(): self
    {
        return new self('No se puede desactivar la sala porque tiene funciones futuras programadas. Cancélelas primero.');
    }

    public static function peliculaConFuncionesFuturas(): self
    {
        return new self('No se puede desactivar la película porque tiene funciones futuras programadas. Cancélelas primero.');
    }
}