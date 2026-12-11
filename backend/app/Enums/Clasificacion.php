<?php

namespace App\Enums;

enum Clasificacion: string
{
    case AA = 'aa';
    case A = 'a';
    case B = 'b';
    case B15 = 'b15';
    case C = 'c';
    case D = 'd';

    public function etiqueta(): string
    {
        return match ($this) {
            self::AA => 'AA',
            self::A => 'A',
            self::B => 'B',
            self::B15 => 'B15',
            self::C => 'C',
            self::D => 'D',
        };
    }
}