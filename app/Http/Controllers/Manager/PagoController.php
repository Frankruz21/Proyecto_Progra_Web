<?php

namespace App\Http\Controllers\Manager;

use App\Exceptions\FacturacionException;
use App\Http\Controllers\Controller;
use App\Models\Pagos;
use App\Services\PagoService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'estado' => ['nullable', Rule::in(['pendiente', 'aprobado', 'rechazado'])],
            'metodo' => ['nullable', Rule::in(['tarjeta', 'transferencia', 'paypal'])],
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $filtrados = Pagos::query()
            ->when($filtros['estado'] ?? null, fn ($q, $v) => $q->where('estado', $v))
            ->when($filtros['metodo'] ?? null, fn ($q, $v) => $q->where('metodo', $v))
            ->when($filtros['desde'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($filtros['hasta'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when($filtros['q'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('referencia', 'like', "%{$v}%")
                        ->orWhereHas('orden', fn ($o) => $o->where('numero', 'like', "%{$v}%"))
                        ->orWhereHas('orden.carrito.user', function ($u) use ($v) {
                            $u->where('primer_nombre', 'like', "%{$v}%")
                                ->orWhere('primer_apellido', 'like', "%{$v}%")
                                ->orWhere('email', 'like', "%{$v}%");
                        });
                });
            });

        // El resumen respeta los filtros aplicados.
        $resumen = [
            'cobrado' => (clone $filtrados)->where('estado', 'aprobado')->sum('monto'),
            'pendientes' => (clone $filtrados)->where('estado', 'pendiente')->count(),
            'rechazados' => (clone $filtrados)->where('estado', 'rechazado')->count(),
        ];

        $pagos = (clone $filtrados)
            ->with(['orden.carrito.user', 'orden.factura'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('manager.pagos.index', compact('pagos', 'resumen', 'filtros'));
    }

    public function show(Pagos $pago)
    {
        $pago->load([
            'orden.carrito.user',
            'orden.detalles.curso',
            'orden.factura.caiRango',
            'orden.pagos',
        ]);

        return view('manager.pagos.show', compact('pago'));
    }

    public function aprobar(Pagos $pago, PagoService $pagos)
    {
        try {
            $pagos->aprobar($pago);
        } catch (FacturacionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'El pago se aprobó correctamente.');
    }

    public function rechazar(Pagos $pago, PagoService $pagos)
    {
        try {
            $pagos->rechazar($pago);
        } catch (FacturacionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'El pago se rechazó.');
    }
}
