<?php

namespace App\Http\Controllers\Manager;

use App\Exceptions\FacturacionException;
use App\Http\Controllers\Controller;
use App\Models\Factura;
use App\Models\Ordenes;
use App\Services\FacturacionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacturaController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'estado' => ['nullable', Rule::in(['emitida', 'anulada'])],
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $facturas = Factura::query()
            ->with('caiRango')
            ->when($filtros['estado'] ?? null, fn ($q, $v) => $q->where('estado', $v))
            ->when($filtros['desde'] ?? null, fn ($q, $v) => $q->whereDate('fecha_emision', '>=', $v))
            ->when($filtros['hasta'] ?? null, fn ($q, $v) => $q->whereDate('fecha_emision', '<=', $v))
            ->when($filtros['q'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('correlativo', 'like', "%{$v}%")
                        ->orWhere('nombre_cliente', 'like', "%{$v}%")
                        ->orWhere('rtn_cliente', 'like', "%{$v}%");
                });
            })
            ->orderByDesc('fecha_emision')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('manager.facturacion.index', compact('facturas', 'filtros'));
    }

    public function show(Factura $factura)
    {
        $factura->load(['caiRango', 'detalles', 'orden.carrito.user', 'anuladaPor']);

        return view('manager.facturacion.show', compact('factura'));
    }

    // Documento imprimible (y guardable como PDF desde el navegador).
    public function imprimir(Factura $factura)
    {
        $factura->load(['caiRango', 'detalles']);

        return view('facturacion.documento', [
            'factura' => $factura,
            'emisor' => config('facturacion.emisor'),
        ]);
    }

    public function store(Request $request, Ordenes $orden, FacturacionService $facturacion)
    {
        // El RTN puede escribirse con guiones; se guardan solo los 14 dígitos.
        $request->merge([
            'rtn_cliente' => preg_replace('/\D/', '', (string) $request->input('rtn_cliente')) ?: null,
        ]);

        $datos = $request->validate([
            'rtn_cliente' => ['nullable', 'digits:14'],
            'nombre_cliente' => ['required', 'string', 'max:255'],
            'direccion_cliente' => ['required', 'string', 'max:255'],
        ], [
            'rtn_cliente.digits' => 'El RTN debe tener 14 dígitos.',
            'nombre_cliente.required' => 'Escribe el nombre del cliente.',
            'direccion_cliente.required' => 'Escribe la dirección del cliente.',
        ]);

        try {
            $factura = $facturacion->emitirDesdeOrden($orden, $datos);
        } catch (FacturacionException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('manager.facturas.show', $factura)
            ->with('success', "La factura {$factura->correlativo} se emitió correctamente.");
    }

    public function anular(Request $request, Factura $factura, FacturacionService $facturacion)
    {
        $datos = $request->validate([
            'motivo_anulacion' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'motivo_anulacion.required' => 'Escribe el motivo de la anulación.',
            'motivo_anulacion.min' => 'Describe el motivo con al menos 10 caracteres.',
        ]);

        try {
            $facturacion->anular($factura, $datos['motivo_anulacion'], $request->user());
        } catch (FacturacionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "La factura {$factura->correlativo} se anuló. Su número no se reutiliza.");
    }
}
