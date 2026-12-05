@extends('layouts.admin')

@section('title', 'Libro de ventas')
@section('page-title', 'Libro de ventas')
@section('page-subtitle', 'Facturas del período para la declaración del ISV')

@push('styles')
    @include('manager.facturacion._estilos')
@endpush

@section('content')

    <form method="GET" action="{{ route('manager.reportes.libro-ventas') }}" class="fx-card fx-filters">
        <div class="fx-card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="periodo">Mes</label>
                    <input type="month" id="periodo" name="periodo" value="{{ $periodo }}" class="form-control">
                </div>
                <div class="col-12 col-md-5">
                    <label for="cai_id">CAI</label>
                    <select id="cai_id" name="cai_id" class="form-select">
                        <option value="">Todos los CAI</option>
                        @foreach ($cais as $cai)
                            <option value="{{ $cai->id }}" @selected((int) $caiId === $cai->id)>
                                {{ $cai->cai }} ({{ $cai->fecha_limite_emision->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-ul w-100">Ver período</button>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('manager.reportes.libro-ventas.exportar', array_filter(['periodo' => $periodo, 'cai_id' => $caiId])) }}"
                       class="btn btn-ul-outline w-100">
                        <i class="bi bi-download me-1"></i>CSV
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div class="text-danger mt-3" style="font-size:12px;">{{ $errors->first() }}</div>
            @endif
        </div>
    </form>

    <div class="fx-strip">
        <div><small>Facturas emitidas</small><strong>{{ number_format($totales->cantidad) }}</strong></div>
        <div><small>Importe exento</small><strong>L {{ number_format($totales->exento, 2) }}</strong></div>
        <div><small>Importe gravado 15%</small><strong>L {{ number_format($totales->gravado, 2) }}</strong></div>
        <div><small>ISV 15%</small><strong>L {{ number_format($totales->isv, 2) }}</strong></div>
        <div><small>Total facturado</small><strong>L {{ number_format($totales->total, 2) }}</strong></div>
    </div>

    @if ($anuladas > 0)
        <p class="fx-muted">
            Este período incluye {{ $anuladas }} {{ $anuladas === 1 ? 'factura anulada' : 'facturas anuladas' }}.
            Aparecen en el listado, pero no suman en los totales.
        </p>
    @endif

    <div class="fx-card">
        <div class="fx-card-header">
            <h2>Detalle de {{ \Carbon\Carbon::createFromFormat('!Y-m', $periodo)->locale('es')->translatedFormat('F \d\e Y') }}</h2>
            <span class="fx-muted">{{ $facturas->total() }} {{ $facturas->total() === 1 ? 'documento' : 'documentos' }}</span>
        </div>

        <div class="table-responsive">
            <table class="table fx-table align-middle">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Correlativo</th>
                        <th>Cliente</th>
                        <th class="fx-num">Exento</th>
                        <th class="fx-num">Gravado 15%</th>
                        <th class="fx-num">ISV 15%</th>
                        <th class="fx-num">Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facturas as $factura)
                        @php $anulada = $factura->estaAnulada(); @endphp
                        <tr @class(['text-muted' => $anulada])>
                            <td>{{ $factura->fecha_emision->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('manager.facturas.show', $factura) }}" class="fx-mono text-decoration-none">{{ $factura->correlativo }}</a>
                            </td>
                            <td>
                                {{ $factura->nombre_cliente }}
                                <div class="fx-muted fx-mono">{{ $factura->rtn_cliente }}</div>
                            </td>
                            <td class="fx-num">{{ $anulada ? '—' : number_format($factura->importe_exento, 2) }}</td>
                            <td class="fx-num">{{ $anulada ? '—' : number_format($factura->importe_gravado_15, 2) }}</td>
                            <td class="fx-num">{{ $anulada ? '—' : number_format($factura->isv_15, 2) }}</td>
                            <td class="fx-num fw-semibold">{{ $anulada ? '—' : number_format($factura->total, 2) }}</td>
                            <td>@include('manager.facturacion._estado', ['estado' => $factura->estado])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="fx-empty">No se emitieron facturas en este período.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($facturas->hasPages())
            <div class="fx-card-body border-top">
                {{ $facturas->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

@endsection
