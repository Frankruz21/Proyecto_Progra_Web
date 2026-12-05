<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\CaiRango;
use App\Models\Factura;
use App\Services\FacturacionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteSarController extends Controller
{
    /** Libro de ventas del mes: base para la declaración mensual del ISV. */
    public function libroVentas(Request $request)
    {
        [$periodo, $inicio, $fin, $caiId] = $this->filtrosLibro($request);

        $base = Factura::query()
            ->whereBetween('fecha_emision', [$inicio, $fin])
            ->when($caiId, fn ($q, $v) => $q->where('cai_id', $v));

        // Las anuladas se listan, pero no suman en los totales.
        $totales = (clone $base)->emitidas()
            ->selectRaw('COUNT(*) AS cantidad,
                COALESCE(SUM(importe_exento), 0) AS exento,
                COALESCE(SUM(importe_gravado_15), 0) AS gravado,
                COALESCE(SUM(isv_15), 0) AS isv,
                COALESCE(SUM(descuento), 0) AS descuento,
                COALESCE(SUM(total), 0) AS total')
            ->first();

        $anuladas = (clone $base)->where('estado', 'anulada')->count();

        $facturas = (clone $base)
            ->with('caiRango')
            ->orderBy('fecha_emision')
            ->orderBy('id')
            ->paginate(50)
            ->withQueryString();

        $cais = CaiRango::orderByDesc('fecha_limite_emision')->get();

        return view('manager.reportes.libro-ventas', compact('facturas', 'totales', 'anuladas', 'periodo', 'caiId', 'cais'));
    }

    public function exportarLibroVentas(Request $request): StreamedResponse
    {
        [$periodo, $inicio, $fin, $caiId] = $this->filtrosLibro($request);

        $consulta = Factura::query()
            ->whereBetween('fecha_emision', [$inicio, $fin])
            ->when($caiId, fn ($q, $v) => $q->where('cai_id', $v))
            ->with('caiRango')
            ->orderBy('fecha_emision')
            ->orderBy('id');

        return response()->streamDownload(function () use ($consulta) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF"); // BOM para que Excel lea bien los acentos

            fputcsv($salida, ['Fecha', 'Correlativo', 'CAI', 'RTN cliente', 'Cliente', 'Importe exento', 'Importe gravado 15%', 'ISV 15%', 'Descuento', 'Total', 'Estado']);

            $consulta->chunk(500, function ($facturas) use ($salida) {
                foreach ($facturas as $f) {
                    $anulada = $f->estaAnulada();

                    fputcsv($salida, [
                        $f->fecha_emision->format('d/m/Y'),
                        $f->correlativo,
                        $f->caiRango?->cai,
                        $f->rtn_cliente,
                        $f->nombre_cliente,
                        // Una factura anulada se reporta con importes en cero.
                        number_format($anulada ? 0 : $f->importe_exento, 2, '.', ''),
                        number_format($anulada ? 0 : $f->importe_gravado_15, 2, '.', ''),
                        number_format($anulada ? 0 : $f->isv_15, 2, '.', ''),
                        number_format($anulada ? 0 : $f->descuento, 2, '.', ''),
                        number_format($anulada ? 0 : $f->total, 2, '.', ''),
                        $anulada ? 'Anulada' : 'Emitida',
                    ]);
                }
            });

            fclose($salida);
        }, "libro-ventas-{$periodo}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Control de correlativos por CAI: consumo, anuladas y saltos en la numeración. */
    public function correlativos(Request $request, FacturacionService $facturacion)
    {
        $cais = CaiRango::orderByDesc('activo')->orderByDesc('fecha_limite_emision')->get();

        $cai = $request->filled('cai_id')
            ? $cais->firstWhere('id', (int) $request->input('cai_id'))
            : $cais->first();

        $auditoria = $cai ? $facturacion->auditarCorrelativos($cai) : null;

        $anuladas = $cai
            ? $cai->facturas()->where('estado', 'anulada')->with('anuladaPor')->orderBy('correlativo')->get()
            : collect();

        return view('manager.reportes.correlativos', compact('cais', 'cai', 'auditoria', 'anuladas'));
    }

    /** @return array{0: string, 1: Carbon, 2: Carbon, 3: ?int} */
    private function filtrosLibro(Request $request): array
    {
        $datos = $request->validate([
            'periodo' => ['nullable', 'date_format:Y-m'],
            'cai_id' => ['nullable', 'integer', 'exists:cai_rangos,id'],
        ]);

        $periodo = $datos['periodo'] ?? now()->format('Y-m');
        $inicio = Carbon::createFromFormat('!Y-m', $periodo)->startOfMonth();

        return [$periodo, $inicio, $inicio->copy()->endOfMonth(), $datos['cai_id'] ?? null];
    }
}
