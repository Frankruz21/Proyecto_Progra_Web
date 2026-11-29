<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\AccesoEstudiante;
use App\Models\Factura;
use Illuminate\Support\Facades\Auth;

class FacturaEstController extends Controller
{
    use AccesoEstudiante;

    private const METODOS = [
        'tarjeta' => 'Pago con tarjeta',
        'transferencia' => 'Transferencia bancaria',
        'paypal' => 'Pago con PayPal',
    ];

    public function index()
    {
        $facturas = $this->propias()
            ->with(['detalles', 'orden.pagos'])
            ->orderByDesc('fecha_emision')
            ->get()
            ->map(fn (Factura $f) => $this->tarjeta($f));

        $stats = [
            'total' => $facturas->count(),
            'pagadas' => $facturas->where('estado', 'pagada')->count(),
            'canceladas' => $facturas->where('estado', 'cancelada')->count(),
        ];

        return view('student.facturas.index', compact('facturas', 'stats'));
    }

    public function descargar(Factura $factura)
    {
        // Solo el dueño de la orden puede descargar la factura
        abort_unless($this->propias()->whereKey($factura->id)->exists(), 403);

        return $this->entregar($factura->pdf_ruta, "factura-{$factura->correlativo}.pdf", true);
    }

    // Facturas cuya orden pertenece a un carrito del usuario autenticado
    private function propias()
    {
        return Factura::whereHas('orden.carrito', fn ($q) => $q->where('user_id', Auth::id()));
    }

    private function tarjeta(Factura $f): array
    {
        $pago = $f->orden?->pagos->sortByDesc('fecha_pago')->first();
        $dinero = fn ($valor) => number_format((float) $valor, 2);

        return [
            'id' => $f->id,
            'numero' => $f->correlativo,
            'concepto' => $f->detalles->pluck('descripcion')->filter()->join(', ') ?: 'Compra de cursos',
            'fecha' => $this->fechaLarga($f->fecha_emision),
            'metodo' => self::METODOS[$pago?->metodo] ?? 'Sin pago registrado',
            'total' => $dinero($f->total),
            // La factura solo existe cuando hubo pago: emitida = pagada, anulada = cancelada
            'estado' => $f->estado === 'anulada' ? 'cancelada' : 'pagada',
            'tiene_pdf' => filled($f->pdf_ruta),
            // Datos para la ventana de detalle
            'detalle' => [
                'numero' => $f->correlativo,
                'fecha' => $this->fechaLarga($f->fecha_emision),
                'cliente' => $f->nombre_cliente,
                'rtn' => $f->rtn_cliente,
                'lineas' => $f->detalles->map(fn ($d) => [
                    'descripcion' => $d->descripcion,
                    'cantidad' => $d->cantidad,
                    'precio' => $dinero($d->precio_unitario),
                    'subtotal' => $dinero($d->subtotal),
                ])->values()->all(),
                'exento' => $dinero($f->importe_exento),
                'gravado' => $dinero($f->importe_gravado_15),
                'isv' => $dinero($f->isv_15),
                'descuento' => $dinero($f->descuento),
                'total' => $dinero($f->total),
                'total_letras' => $f->total_letras,
            ],
        ];
    }
}
