<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Error de negocio del carrito (curso ya adquirido, curso no publicado, etc.).
 * Los controladores muestran el mensaje tal cual al usuario.
 */
class CarritoException extends RuntimeException
{
}
