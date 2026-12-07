<?php

namespace App\Enums;

enum EstadoFuncion: string
{
    case Programada = 'programada';
    case Cancelada = 'cancelada';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Programada => 'Programada',
            self::Cancelada => 'Cancelada',
        };
    }

    /** @return array<int, self> */
    public function transicionesPermitidas(): array
    {
        return match ($this) {
            self::Programada => [self::Cancelada],
            self::Cancelada => [],
        };
    }

    public function puedePasarA(self $destino): bool
    {
        return in_array($destino, $this->transicionesPermitidas(), true);
    }

    public function esFinal(): bool
    {
        return $this->transicionesPermitidas() === [];
    }
}