<?php

namespace App\Services;

use App\Models\Carrito;
use App\Models\Cupones;
use App\Models\Ordenes;
use App\Models\User;
use DomainException;

class CuponService
{
    /** Motivo por el que el cupón no se puede usar hoy, o null si es válido. */
    public function motivoNoAplicable(Cupones $cupon, User $usuario): ?string
    {
        $hoy = today();

        if (! $cupon->activo) {
            return 'Este cupón no está activo.';
        }
        if ($cupon->fecha_inicio && $cupon->fecha_inicio->gt($hoy)) {
            return 'Este cupón todavía no está vigente.';
        }
        if ($cupon->fecha_fin && $cupon->fecha_fin->lt($hoy)) {
            return 'Este cupón ya venció.';
        }
        if ($cupon->usos_maximos !== null && $cupon->usos_actuales >= $cupon->usos_maximos) {
            return 'Este cupón alcanzó su límite de usos.';
        }
        if ($this->yaUsadoPor($cupon, $usuario)) {
            return 'Ya usaste este cupón anteriormente.';
        }

        return null;
    }

    public function yaUsadoPor(Cupones $cupon, User $usuario): bool
    {
        return Ordenes::where('cupon_id', $cupon->id)
            ->where('estado', '!=', 'fallida')
            ->whereHas('carrito', fn ($q) => $q->where('user_id', $usuario->id))
            ->exists();
    }

    /** Aplica un código escrito por el usuario. @throws DomainException */
    public function aplicar(Carrito $carrito, string $codigo): Cupones
    {
        $cupon = Cupones::where('codigo', strtoupper(trim($codigo)))->first();

        if (! $cupon) {
            throw new DomainException('El cupón ingresado no es válido.');
        }

        if ($motivo = $this->motivoNoAplicable($cupon, $carrito->user)) {
            throw new DomainException($motivo);
        }

        $carrito->update(['cupon_id' => $cupon->id]);

        return $cupon;
    }

    public function quitar(Carrito $carrito): void
    {
        $carrito->update(['cupon_id' => null]);
    }

    /**
     * Descuento que corresponde hoy al carrito. Si el cupón guardado dejó de ser
     * válido (venció, se agotó, ya se usó) se desvincula y se devuelve el motivo.
     *
     * @return array{cupon: ?Cupones, descuento: float, aviso: ?string}
     */
    public function evaluar(Carrito $carrito, float $subtotal): array
    {
        $cupon = $carrito->cupon;

        if (! $cupon) {
            return ['cupon' => null, 'descuento' => 0.0, 'aviso' => null];
        }

        if ($motivo = $this->motivoNoAplicable($cupon, $carrito->user)) {
            $this->quitar($carrito);
            $carrito->unsetRelation('cupon');

            return ['cupon' => null, 'descuento' => 0.0, 'aviso' => $motivo];
        }

        return ['cupon' => $cupon, 'descuento' => $cupon->calcularDescuento($subtotal), 'aviso' => null];
    }
}