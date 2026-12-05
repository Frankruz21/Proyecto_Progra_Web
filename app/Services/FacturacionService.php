<?php

namespace App\Services;

use App\Exceptions\FacturacionException;
use App\Models\CaiRango;
use App\Models\Factura;
use App\Models\FacturaDetalle;
use App\Models\Ordenes;
use App\Models\Orden_Detalles;
use App\Models\User;
use App\Support\NumeroALetras;
use Illuminate\Support\Facades\DB;

class FacturacionService
{
    /** Código de tipo de documento dentro del correlativo SAR (01 = factura). */
    public const TIPO_FACTURA = '01';

    /** Valor que se guarda en factura_detalles.tipo_impuesto. Ajustar si tu columna usa otro valor. */
    public const IMPUESTO_GRAVADO = 'gravado';

    public const TASA_ISV = 15;

    /**
     * Emite la factura de una orden pagada, consumiendo el siguiente número del CAI activo.
     *
     * @param  array{rtn_cliente: ?string, nombre_cliente: string, direccion_cliente: string}  $cliente
     */
    public function emitirDesdeOrden(Ordenes $orden, array $cliente): Factura
    {
        return DB::transaction(function () use ($orden, $cliente) {
            // Se bloquea la orden: dos clics simultáneos no pueden generar dos facturas.
            $orden = Ordenes::with(['detalles.curso', 'factura', 'pagos'])
                ->lockForUpdate()
                ->findOrFail($orden->id);

            if ($orden->factura) {
                throw new FacturacionException("La orden {$orden->numero} ya tiene la factura {$orden->factura->correlativo}.");
            }

            if (! $orden->pagos->contains('estado', 'aprobado')) {
                throw new FacturacionException('No se puede facturar una orden que no tiene un pago aprobado.');
            }

            if ($orden->detalles->isEmpty()) {
                throw new FacturacionException('La orden no tiene cursos para facturar.');
            }

            $cai = $this->obtenerCaiParaEmitir();

            // Numeración consecutiva. La fila del CAI está bloqueada hasta que termine la transacción.
            $numero = $cai->correlativo_actual + 1;
            $cai->update(['correlativo_actual' => $numero]);

            $gravado = (float) $orden->gravado_15;
            $isv = (float) $orden->isv_15;
            $total = (float) $orden->total;
            $exento = round(max(0, $total - $gravado - $isv), 2);

            $rtn = $cliente['rtn_cliente'] ?: config('facturacion.rtn_consumidor_final');

            $factura = Factura::create([
                'orden_id' => $orden->id,
                'cai_id' => $cai->id,
                'correlativo' => $cai->formatearCorrelativo($numero),
                'fecha_emision' => now(),
                'rtn_cliente' => $rtn,
                'nombre_cliente' => $cliente['nombre_cliente'],
                'direccion_cliente' => $cliente['direccion_cliente'],
                'importe_exento' => $exento,
                'importe_gravado_15' => $gravado,
                'isv_15' => $isv,
                'descuento' => (float) $orden->descuento,
                'total' => $total,
                'total_letras' => NumeroALetras::lempiras($total),
                'estado' => 'emitida',
            ]);

            foreach ($orden->detalles as $detalle) {
                $precio = (float) $detalle->precio;
                $descuento = (float) $detalle->descuento;

                FacturaDetalle::create([
                    'factura_id' => $factura->id,
                    'curso_id' => $detalle->curso_id,
                    'descripcion' => $this->descripcionDetalle($detalle),
                    'cantidad' => 1,
                    'precio_unitario' => $precio,
                    'descuento' => $descuento,
                    'tipo_impuesto' => self::IMPUESTO_GRAVADO,
                    'porcentaje_isv' => self::TASA_ISV,
                    'subtotal' => round($precio - $descuento, 2),
                ]);
            }

            return $factura;
        });
    }

    /**
     * Anula una factura. El registro y su número se conservan: el SAR exige poder
     * justificar cada correlativo del rango, por eso nunca se borra ni se reutiliza.
     */
    public function anular(Factura $factura, string $motivo, User $usuario): Factura
    {
        return DB::transaction(function () use ($factura, $motivo, $usuario) {
            $factura = Factura::lockForUpdate()->findOrFail($factura->id);

            if ($factura->estaAnulada()) {
                throw new FacturacionException("La factura {$factura->correlativo} ya estaba anulada.");
            }

            $factura->update([
                'estado' => 'anulada',
                'motivo_anulacion' => $motivo,
                'anulada_at' => now(),
                'anulada_por' => $usuario->id,
            ]);

            return $factura;
        });
    }

    /**
     * Revisa la numeración de un CAI: cuántas facturas se emitieron y anularon,
     * y si hay números del rango consumido sin factura (saltos), que habría que justificar.
     *
     * @return array{emitidas: int, anuladas: int, validas: int, saltos: array<int, array{0:int,1:int}>}
     */
    public function auditarCorrelativos(CaiRango $cai): array
    {
        $facturas = $cai->facturas()->get(['correlativo', 'estado']);

        $usados = $facturas
            ->map(fn ($f) => (int) substr($f->correlativo, -8))
            ->sort()
            ->values();

        $saltos = [];
        $esperado = $cai->rango_inicial;

        foreach ($usados as $numero) {
            if ($numero > $esperado) {
                $saltos[] = [$esperado, $numero - 1];
            }
            $esperado = $numero + 1;
        }

        if ($esperado <= $cai->correlativo_actual) {
            $saltos[] = [$esperado, $cai->correlativo_actual];
        }

        $anuladas = $facturas->where('estado', 'anulada')->count();

        return [
            'emitidas' => $facturas->count(),
            'anuladas' => $anuladas,
            'validas' => $facturas->count() - $anuladas,
            'saltos' => $saltos,
        ];
    }

    private function obtenerCaiParaEmitir(): CaiRango
    {
        $candidatos = CaiRango::where('activo', true)
            ->where('tipo_documento', self::TIPO_FACTURA)
            ->orderBy('fecha_limite_emision')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($candidatos->isEmpty()) {
            throw new FacturacionException('No hay un CAI activo para emitir facturas. Registra o activa uno en Rangos CAI.');
        }

        $cai = $candidatos->first(fn (CaiRango $c) => $c->puedeEmitir());

        if (! $cai) {
            $referencia = $candidatos->first();

            throw new FacturacionException(
                $referencia->estaVencido()
                    ? "El CAI {$referencia->cai} venció el {$referencia->fecha_limite_emision->format('d/m/Y')}. Registra el nuevo CAI autorizado por el SAR."
                    : "Se agotó el rango autorizado del CAI {$referencia->cai}. Solicita un nuevo rango al SAR y regístralo."
            );
        }

        return $cai;
    }

    private function descripcionDetalle(Orden_Detalles $detalle): string
    {
        $curso = $detalle->curso;

        // Ajusta el nombre de la columna si tu tabla de cursos no usa "titulo".
        return $curso?->titulo ?? $curso?->nombre ?? 'Curso #' . $detalle->curso_id;
    }
}
