<?php

namespace App\Services;

use App\Models\Carrito;
use App\Models\Ordenes;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrdenService
{
    // Estados con los que nace cada registro. Ajústalos si tus enums usan otros valores.
    public const ESTADO_ORDEN = 'pendiente';
    public const ESTADO_PAGO = 'pendiente';
    public const ESTADO_CARRITO_CERRADO = 'convertido';

    public function __construct(private CarritoService $carritos)
    {
    }

    /**
     * Convierte el carrito en orden + detalles + pago, todo en una transacción.
     * Los totales se recalculan aquí; nunca se toman del formulario.
     *
     * @param  array{nombre_razon_social:string, rtn:?string, direccion:string, correo:string, telefono:?string, metodo:string}  $datos
     */
    public function crearDesdeCarrito(Carrito $carrito, array $datos): Ordenes
    {
        return DB::transaction(function () use ($carrito, $datos) {
            // Bloqueo para que un doble clic no genere dos órdenes del mismo carrito.
            $carrito = Carrito::whereKey($carrito->getKey())->lockForUpdate()->firstOrFail();

            if ($carrito->estado === self::ESTADO_CARRITO_CERRADO) {
                throw new DomainException('Este carrito ya fue procesado.');
            }

            $carrito->load('items.curso');

            if ($carrito->items->isEmpty()) {
                throw new DomainException('Tu carrito está vacío.');
            }

            $resumen = $this->carritos->resumen($carrito->items);

            $orden = Ordenes::create([
                'numero' => 'TMP' . Str::random(12), // se reemplaza con el id justo abajo
                'carrito_id' => $carrito->id,
                'cupon_id' => $carrito->cupon_id ?? null,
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
                    'descuento' => data_get($item, 'descuento', 0),
                ]);
            }

            $orden->pagos()->create([
                'metodo' => $datos['metodo'],
                'monto' => $resumen['total'],
                'estado' => self::ESTADO_PAGO,
                'referencia' => 'PAG-' . strtoupper(Str::random(10)),
            ]);

            $carrito->update(['estado' => self::ESTADO_CARRITO_CERRADO]);

            return $orden;
        });
    }
}
