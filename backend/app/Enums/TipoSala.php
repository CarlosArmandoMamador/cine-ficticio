<?php

namespace App\Enums;

enum TipoSala: string
{
    case DosD = '2d';
    case TresD = '3d';
    case Vip = 'vip';

    public function etiqueta(): string
    {
        return match ($this) {
            self::DosD => '2D',
            self::TresD => '3D',
            self::Vip => 'VIP',
        };
    }
}
