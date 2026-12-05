@extends('layouts.admin')

@section('title', 'Facturas')
@section('page-title', 'Facturas')
@section('page-subtitle', 'Facturas emitidas con CAI autorizado por el SAR')

@push('styles')
    @include('manager.facturacion._estilos')
@endpush

@section('content')

    <form method="GET" action="{{ route('manager.facturas.index') }}" class="fx-card fx-filters">
        <div class="fx-card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-4">
                    <label for="q">Buscar</label>
                    <input type="search" id="q" name="q" value="{{ $filtros['q'] ?? '' }}"
                           class="form-control" placeholder="Correlativo, cliente o RTN">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="emitida" @selected(($filtros['estado'] ?? '') === 'emitida')>Emitida</option>
                        <option value="anulada" @selected(($filtros['estado'] ?? '') === 'anulada')>Anulada</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="desde">Desde</label>
                    <input type="date" id="desde" name="desde" value="{{ $filtros['desde'] ?? '' }}" class="form-control">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="hasta">Hasta</label>
                    <input type="date" id="hasta" name="hasta" value="{{ $filtros['hasta'] ?? '' }}" class="form-control">
                </div>
                <div class="col-6 col-lg-2">
                    <button type="submit" class="btn btn-ul w-100">Filtrar</button>
                </div>
            </div>

            @if ($errors->any())
                <div class="text-danger mt-3" style="font-size:12px;">{{ $errors->first() }}</div>
            @endif
        </div>
    </form>

    <div class="fx-card">
        <div class="fx-card-header">
            <h2>Facturas</h2>
            <div class="d-flex align-items-center gap-3">
                <span class="fx-muted">{{ $facturas->total() }} {{ $facturas->total() === 1 ? 'resultado' : 'resultados' }}</span>
                <a href="{{ route('manager.cai.index') }}" class="btn btn-ul-outline btn-sm">Rangos CAI</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table fx-table align-middle">
                <thead>
                    <tr>
                        <th>Correlativo</th>
                        <th>Fecha de emisión</th>
                        <th>Cliente</th>
                        <th class="fx-num">Total</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facturas as $factura)
                        <tr @class(['text-muted' => $factura->estaAnulada()])>
                            <td class="fx-mono fw-semibold">{{ $factura->correlativo }}</td>
                            <td>{{ $factura->fecha_emision->format('d/m/Y H:i') }}</td>
                            <td>
                                {{ $factura->nombre_cliente }}
                                <div class="fx-muted fx-mono">{{ $factura->rtn_cliente }}</div>
                            </td>
                            <td class="fx-num fw-semibold">
                                <span @class(['text-decoration-line-through' => $factura->estaAnulada()])>
                                    L {{ number_format($factura->total, 2) }}
                                </span>
                            </td>
                            <td>@include('manager.facturacion._estado', ['estado' => $factura->estado])</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('manager.facturas.show', $factura) }}" class="btn btn-sm btn-ul-outline">Ver</a>
                                <a href="{{ route('manager.facturas.imprimir', $factura) }}" target="_blank" rel="noopener"
                                   class="btn btn-sm btn-ul-outline" title="Abrir para imprimir">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="fx-empty">
                                    No hay facturas con estos filtros.
                                    <div class="mt-1">Las facturas se emiten desde el detalle de un pago aprobado.</div>
                                </div>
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
