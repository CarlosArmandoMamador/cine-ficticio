<?php

namespace App\Enums;

enum EstadoPago: string
{
    case Aprobado = 'aprobado';
    case Rechazado = 'rechazado';
    case Reembolsado = 'reembolsado';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Aprobado => 'Aprobado',
            self::Rechazado => 'Rechazado',
            self::Reembolsado => 'Reembolsado',
        };
    }

    /** @return array<int, self> */
    public function transicionesPermitidas(): array
    {
        return match ($this) {
            self::Aprobado => [self::Reembolsado],
            self::Rechazado, self::Reembolsado => [],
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