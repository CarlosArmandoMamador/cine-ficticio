<?php

namespace App\Enums;

enum TipoAsiento: string
{
    case Estandar = 'estandar';
    case Preferente = 'preferente';
    case Accesible = 'accesible';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Estandar => 'Estándar',
            self::Preferente => 'Preferente',
            self::Accesible => 'Accesible',
        };
    }
}