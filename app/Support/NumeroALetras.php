<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Convierte un monto en lempiras a letras, como lo exige la factura.
 * Ejemplo: 1,234.50 => "MIL DOSCIENTOS TREINTA Y CUATRO LEMPIRAS CON 50/100"
 */
class NumeroALetras
{
    private const UNIDADES = [
        '', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE',
        'DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE',
        'DIECIOCHO', 'DIECINUEVE', 'VEINTE', 'VEINTIUNO', 'VEINTIDÓS', 'VEINTITRÉS',
        'VEINTICUATRO', 'VEINTICINCO', 'VEINTISÉIS', 'VEINTISIETE', 'VEINTIOCHO', 'VEINTINUEVE',
    ];

    private const DECENAS = [
        3 => 'TREINTA', 4 => 'CUARENTA', 5 => 'CINCUENTA',
        6 => 'SESENTA', 7 => 'SETENTA', 8 => 'OCHENTA', 9 => 'NOVENTA',
    ];

    private const CENTENAS = [
        1 => 'CIENTO', 2 => 'DOSCIENTOS', 3 => 'TRESCIENTOS', 4 => 'CUATROCIENTOS',
        5 => 'QUINIENTOS', 6 => 'SEISCIENTOS', 7 => 'SETECIENTOS', 8 => 'OCHOCIENTOS', 9 => 'NOVECIENTOS',
    ];

    public static function lempiras(float|int|string $monto): string
    {
        // Se separa por texto para evitar errores de redondeo de los decimales flotantes.
        [$enteros, $centavos] = explode('.', number_format((float) $monto, 2, '.', ''));
        $enteros = (int) $enteros;

        if ($enteros > 999_999_999) {
            throw new InvalidArgumentException('El monto excede el máximo soportado.');
        }

        $letras = self::entero($enteros);

        if ($enteros === 1) {
            $moneda = 'LEMPIRA';
        } elseif ($enteros >= 1_000_000 && $enteros % 1_000_000 === 0) {
            $moneda = 'DE LEMPIRAS';
        } else {
            $moneda = 'LEMPIRAS';
        }

        return "{$letras} {$moneda} CON {$centavos}/100";
    }

    private static function entero(int $n): string
    {
        if ($n === 0) {
            return 'CERO';
        }

        $partes = [];
        $millones = intdiv($n, 1_000_000);
        $miles = intdiv($n % 1_000_000, 1000);
        $resto = $n % 1000;

        if ($millones) {
            $partes[] = $millones === 1 ? 'UN MILLÓN' : self::menorMil($millones, true) . ' MILLONES';
        }

        if ($miles) {
            $partes[] = $miles === 1 ? 'MIL' : self::menorMil($miles, true) . ' MIL';
        }

        if ($resto) {
            // Siempre va seguido de "LEMPIRA(S)", que es masculino: "veintiún lempiras", "un lempira".
            $partes[] = self::menorMil($resto, true);
        }

        return implode(' ', $partes);
    }

    /** Convierte de 1 a 999. Con $apocope, "UNO" pasa a "UN" y "VEINTIUNO" a "VEINTIÚN". */
    private static function menorMil(int $n, bool $apocope = false): string
    {
        if ($n === 100) {
            return 'CIEN';
        }

        $centena = intdiv($n, 100);
        $resto = $n % 100;
        $texto = $centena ? self::CENTENAS[$centena] : '';

        if ($resto) {
            $texto .= ($texto ? ' ' : '');

            if ($resto < 30) {
                $texto .= self::UNIDADES[$resto];
            } else {
                $texto .= self::DECENAS[intdiv($resto, 10)];
                if ($resto % 10) {
                    $texto .= ' Y ' . self::UNIDADES[$resto % 10];
                }
            }
        }

        if ($apocope) {
            $texto = preg_replace('/VEINTIUNO$/u', 'VEINTIÚN', $texto);
            $texto = preg_replace('/UNO$/u', 'UN', $texto);
        }

        return $texto;
    }
}
