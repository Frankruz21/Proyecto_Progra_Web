<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Error de negocio del módulo de facturación (CAI vencido, rango agotado, etc.).
 * Los controladores lo capturan y muestran el mensaje tal cual al administrador.
 */
class FacturacionException extends RuntimeException
{
}
