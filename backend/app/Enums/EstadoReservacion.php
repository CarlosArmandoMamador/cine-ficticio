<?php

namespace App\Enums;

enum EstadoReservacion: string
{
    case Pendiente = 'pendiente';
    case Confirmada = 'confirmada';
    case Cancelada = 'cancelada';
    case Expirada = 'expirada';
    case Utilizada = 'utilizada';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Pendiente => 'Pendiente',
            self::Confirmada => 'Confirmada',
            self::Cancelada => 'Cancelada',
            self::Expirada => 'Expirada',
            self::Utilizada => 'Utilizada',
        };
    }

    /** @return array<int, self> */
    public function transicionesPermitidas(): array
    {
        return match ($this) {
            self::Pendiente => [self::Confirmada, self::Cancelada, self::Expirada],
            self::Confirmada => [self::Cancelada, self::Utilizada],
            self::Cancelada, self::Expirada, self::Utilizada => [],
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

        /**
     * ¿Este estado retiene los asientos (activo = 1)? Una sola definición para
     * D-15, D-51 y D-52 (D-60 B1).
     */
    public function retieneAsientos(): bool
    {
        return match ($this) {
            self::Pendiente, self::Confirmada, self::Utilizada => true,
            self::Cancelada, self::Expirada => false,
        };
    }

    /** @return array<int, self> */
    public static function queRetienenAsientos(): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $estado): bool => $estado->retieneAsientos(),
        ));
    }
}
