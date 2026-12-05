@extends('layouts.admin')

@section('title', 'Pagos')
@section('page-title', 'Pagos')
@section('page-subtitle', 'Revisa los pagos de las órdenes y su facturación')

@push('styles')
    @include('manager.facturacion._estilos')
@endpush

@section('content')

    @php
        $metodos = [
            'tarjeta' => ['Tarjeta', 'bi-credit-card'],
            'transferencia' => ['Transferencia', 'bi-bank'],
            'paypal' => ['PayPal', 'bi-paypal'],
        ];
    @endphp

    <div class="fx-strip">
        <div>
            <small>Cobrado</small>
            <strong>L {{ number_format($resumen['cobrado'], 2) }}</strong>
        </div>
        <div>
            <small>Pagos por revisar</small>
            <strong>{{ $resumen['pendientes'] }}</strong>
        </div>
        <div>
            <small>Pagos rechazados</small>
            <strong>{{ $resumen['rechazados'] }}</strong>
        </div>
    </div>

    <form method="GET" action="{{ route('manager.pagos.index') }}" class="fx-card fx-filters">
        <div class="fx-card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-3">
                    <label for="q">Buscar</label>
                    <input type="search" id="q" name="q" value="{{ $filtros['q'] ?? '' }}"
                           class="form-control" placeholder="N.º de orden, referencia o cliente">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        @foreach (['pendiente' => 'Pendiente', 'aprobado' => 'Aprobado', 'rechazado' => 'Rechazado'] as $valor => $texto)
                            <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $texto }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="metodo">Método</label>
                    <select id="metodo" name="metodo" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($metodos as $valor => [$texto])
                            <option value="{{ $valor }}" @selected(($filtros['metodo'] ?? '') === $valor)>{{ $texto }}</option>
                        @endforeach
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
                <div class="col-12 col-lg-1 d-flex gap-2">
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
            <h2>Pagos registrados</h2>
            <span class="fx-muted">{{ $pagos->total() }} {{ $pagos->total() === 1 ? 'resultado' : 'resultados' }}</span>
        </div>

        <div class="table-responsive">
            <table class="table fx-table align-middle">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Cliente</th>
                        <th>Método</th>
                        <th class="fx-num">Monto</th>
                        <th>Estado</th>
                        <th>Factura</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pagos as $pago)
                        @php
                            $cliente = $pago->orden?->carrito?->user;
                            [$metodoTexto, $metodoIcono] = $metodos[$pago->metodo] ?? [ucfirst($pago->metodo), 'bi-cash'];
                            $factura = $pago->orden?->factura;
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $pago->orden?->numero ?? '#' . $pago->orden_id }}</td>
                            <td>
                                {{ $cliente?->nombre_completo ?? '—' }}
                                @if ($cliente)
                                    <div class="fx-muted">{{ $cliente->email }}</div>
                                @endif
                            </td>
                            <td>
                                <i class="bi {{ $metodoIcono }} me-1 text-secondary"></i>{{ $metodoTexto }}
                                @if ($pago->ultimos_4)
                                    <div class="fx-muted fx-mono">•••• {{ $pago->ultimos_4 }}</div>
                                @elseif ($pago->referencia)
                                    <div class="fx-muted fx-mono">{{ $pago->referencia }}</div>
                                @endif
                            </td>
                            <td class="fx-num fw-semibold">L {{ number_format($pago->monto, 2) }}</td>
                            <td>@include('manager.facturacion._estado', ['estado' => $pago->estado])</td>
                            <td>
                                @if ($factura)
                                    <a href="{{ route('manager.facturas.show', $factura) }}" class="fx-mono text-decoration-none">{{ $factura->correlativo }}</a>
                                @elseif ($pago->estado === 'aprobado')
                                    <span class="fx-muted">Sin facturar</span>
                                @else
                                    <span class="fx-muted">—</span>
                                @endif
                            </td>
                            <td class="fx-muted">{{ ($pago->fecha_pago ?? $pago->created_at)->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('manager.pagos.show', $pago) }}" class="btn btn-sm btn-ul-outline">Ver detalle</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="fx-empty">
                                    No hay pagos con estos filtros.
                                    <a href="{{ route('manager.pagos.index') }}">Quitar filtros</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pagos->hasPages())
            <div class="fx-card-body border-top">
                {{ $pagos->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

@endsection
