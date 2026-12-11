<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Base de todas las violaciones de reglas de negocio (D-21).
 * El mensaje debe estar escrito para que el usuario lo pueda leer.
 */
class ExcepcionDeNegocio extends RuntimeException
{
}