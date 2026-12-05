<?php

namespace App\Services;

use App\Exceptions\FacturacionException;
use App\Models\Matricula;
use App\Models\Ordenes;
use App\Models\Pagos;
use Illuminate\Support\Facades\DB;

class PagoService
{
    /** Valor de ordenes.estado cuando está totalmente pagada. Ajustar al que use tu checkout. */
    public const ORDEN_PAGADA = 'pagada';

    /**
     * Aprueba un pago pendiente (p. ej. una transferencia revisada a mano).
     * Si con él la orden queda cubierta, se marca como pagada y se matricula al estudiante.
     */
    public function aprobar(Pagos $pago): Pagos
    {
        return DB::transaction(function () use ($pago) {
            $pago = Pagos::lockForUpdate()->findOrFail($pago->id);

            if ($pago->estado !== 'pendiente') {
                throw new FacturacionException('Solo se pueden aprobar pagos que están pendientes.');
            }

            $pago->update(['estado' => 'aprobado', 'fecha_pago' => now()]);

            $orden = Ordenes::with(['carrito', 'detalles'])->lockForUpdate()->findOrFail($pago->orden_id);
            $pagado = (float) $orden->pagos()->where('estado', 'aprobado')->sum('monto');

            if ($pagado + 0.001 >= (float) $orden->total) {
                $orden->update(['estado' => self::ORDEN_PAGADA]);

                foreach ($orden->detalles as $detalle) {
                    // firstOrCreate: si el checkout ya matriculó, no se duplica (user_id + curso_id es único).
                    Matricula::firstOrCreate(
                        ['user_id' => $orden->carrito->user_id, 'curso_id' => $detalle->curso_id],
                        ['orden_id' => $orden->id, 'fecha_matricula' => now(), 'estado' => 'activo']
                    );
                }
            }

            return $pago;
        });
    }

    public function rechazar(Pagos $pago): Pagos
    {
        return DB::transaction(function () use ($pago) {
            $pago = Pagos::lockForUpdate()->findOrFail($pago->id);

            if ($pago->estado !== 'pendiente') {
                throw new FacturacionException('Solo se pueden rechazar pagos que están pendientes.');
            }

            $pago->update(['estado' => 'rechazado']);

            return $pago;
        });
    }
}
