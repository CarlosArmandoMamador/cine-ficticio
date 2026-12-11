<?php

namespace App\Enums;

enum Rol: string
{
    case Cliente = 'cliente';
    case Empleado = 'empleado';
    case Administrador = 'administrador';

    public function etiqueta(): string

    {
        return match ($this) {
            self::Cliente => 'Cliente',
            self::Empleado => 'Empleado',
            self::Administrador => 'Administrador',
        };
    }


        public function rutaInicio(): string
    {
        return match ($this) {
            self::Cliente => 'cliente.inicio',
            self::Empleado => 'empleado.inicio',
            self::Administrador => 'admin.inicio',
        };
    }
    
}