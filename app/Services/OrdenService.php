<?php

namespace App\Services;

use App\Models\Carrito;
use App\Models\Ordenes;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Cupones;
use Illuminate\Support\Collection;

class OrdenService
{
    public const ESTADO_ORDEN = 'pendiente';
    public const ESTADO_PAGO = 'pendiente';

    public function __construct(private CarritoService $carritos, private CuponService $cupones)
    {
    }

    /**
     * @param  array{nombre_razon_social:string, rtn:?string, direccion:string, correo:string, telefono:?string, metodo:string}  $datos
     */
    public function crearDesdeCarrito(Carrito $carrito, array $datos): Ordenes
    {
        return DB::transaction(function () use ($carrito, $datos) {
            $carrito = Carrito::whereKey($carrito->getKey())->lockForUpdate()->firstOrFail();
            $carrito->load('items.curso', 'user');

            if ($carrito->items->isEmpty()) {
                throw new DomainException('Tu carrito está vacío.');
            }

            $cupon = $carrito->cupon_id
                ? Cupones::whereKey($carrito->cupon_id)->lockForUpdate()->first()
                : null;

            $motivo = $cupon ? $this->cupones->motivoNoAplicable($cupon, $carrito->user) : null;

            if ($motivo) {
                throw new DomainException($motivo);
            }

            $subtotal = round((float) $carrito->items->sum('precio_unitario'), 2);
            $resumen = $this->carritos->resumen($carrito->items, $cupon?->calcularDescuento($subtotal) ?? 0.0);
            $reparto = $this->repartirDescuento($carrito->items, $resumen['descuento']);

            $orden = Ordenes::create([
                'numero' => 'TMP' . Str::random(12),
                'carrito_id' => $carrito->id,
                'cupon_id' => $cupon?->id,
                'subtotal' => $resumen['subtotal'],
                'descuento' => $resumen['descuento'],
                'gravado_15' => $resumen['gravado_15'],
                'isv_15' => $resumen['isv_15'],
                'total' => $resumen['total'],
                'estado' => self::ESTADO_ORDEN,
                'fecha' => now(),
                'fiscal_nombre' => $datos['nombre_razon_social'],
                'fiscal_rtn' => $datos['rtn'] ?? null,
                'fiscal_direccion' => $datos['direccion'],
                'fiscal_correo' => $datos['correo'],
                'fiscal_telefono' => $datos['telefono'] ?? null,
            ]);

            $orden->update(['numero' => 'ORD-' . now()->format('Y') . '-' . str_pad((string) $orden->id, 6, '0', STR_PAD_LEFT)]);

            foreach ($carrito->items as $item) {
                $orden->detalles()->create([
                    'curso_id' => $item->curso_id,
                    'precio' => $item->precio_unitario,
                    'descuento' => $reparto[$item->id] ?? 0,
                ]);
            }

            $orden->pagos()->create([
                'metodo' => $datos['metodo'],
                'monto' => $resumen['total'],
                'estado' => self::ESTADO_PAGO,
                'referencia' => 'PAG-' . strtoupper(Str::random(10)),
            ]);

            $cupon?->increment('usos_actuales');

            // El carrito es permanente: se vacía y se libera el cupón para la próxima compra.
            $carrito->items()->delete();
            $carrito->update(['cupon_id' => null]);

            return $orden;
        });
    }

    private function repartirDescuento(Collection $items, float $descuento): array
    {
        $subtotal = (float) $items->sum('precio_unitario');

        if ($descuento <= 0 || $subtotal <= 0) {
            return [];
        }

        $reparto = [];
        $acumulado = 0.0;
        $ultimo = $items->count() - 1;

        foreach ($items->values() as $i => $item) {
            $parte = $i === $ultimo
                ? round($descuento - $acumulado, 2)
                : round($descuento * ((float) $item->precio_unitario / $subtotal), 2);

            $reparto[$item->id] = $parte;
            $acumulado = round($acumulado + $parte, 2);
        }

        return $reparto;
    }
}
