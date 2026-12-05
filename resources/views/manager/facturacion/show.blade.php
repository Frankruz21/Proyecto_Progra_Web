@extends('layouts.admin')

@section('title', 'Factura ' . $factura->correlativo)
@section('page-title', 'Factura')
@section('page-subtitle', $factura->correlativo)

@push('styles')
    @include('manager.facturacion._estilos')
@endpush

@section('content')

    @php
        $cai = $factura->caiRango;
        $cliente = $factura->orden?->carrito?->user;
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <a href="{{ route('manager.facturas.index') }}" class="btn btn-ul-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver a facturas
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('manager.facturas.imprimir', $factura) }}" target="_blank" rel="noopener" class="btn btn-ul btn-sm">
                <i class="bi bi-printer me-1"></i>Imprimir
            </a>

            @unless ($factura->estaAnulada())
                <button type="button" class="btn btn-outline-danger btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAnular">
                    Anular factura
                </button>
            @endunless
        </div>
    </div>

    @if ($factura->estaAnulada())
        <div class="alert alert-secondary">
            <strong>Factura anulada</strong>
            el {{ $factura->anulada_at?->format('d/m/Y H:i') }}
            @if ($factura->anuladaPor) por {{ $factura->anuladaPor->nombre_completo }} @endif.
            <div class="mt-1">Motivo: {{ $factura->motivo_anulacion }}</div>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-12 col-xl-8">

            <div class="fx-card">
                <div class="fx-card-header">
                    <h2>Detalle de la factura</h2>
                    @include('manager.facturacion._estado', ['estado' => $factura->estado])
                </div>

                <div class="table-responsive">
                    <table class="table fx-table">
                        <thead>
                            <tr>
                                <th>Descripción</th>
                                <th class="fx-num">Cant.</th>
                                <th class="fx-num">Precio</th>
                                <th class="fx-num">Descuento</th>
                                <th class="fx-num">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($factura->detalles as $detalle)
                                <tr>
                                    <td>{{ $detalle->descripcion }}</td>
                                    <td class="fx-num">{{ $detalle->cantidad }}</td>
                                    <td class="fx-num">L {{ number_format($detalle->precio_unitario, 2) }}</td>
                                    <td class="fx-num">L {{ number_format($detalle->descuento, 2) }}</td>
                                    <td class="fx-num">L {{ number_format($detalle->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="fx-card-body border-top">
                    <div class="fx-totals">
                        <div><span>Importe exento</span><span class="fx-num">L {{ number_format($factura->importe_exento, 2) }}</span></div>
                        <div><span>Importe gravado 15%</span><span class="fx-num">L {{ number_format($factura->importe_gravado_15, 2) }}</span></div>
                        <div><span>ISV 15%</span><span class="fx-num">L {{ number_format($factura->isv_15, 2) }}</span></div>
                        <div><span>Descuento</span><span class="fx-num">L {{ number_format($factura->descuento, 2) }}</span></div>
                        <div class="fx-total-final"><span>Total</span><span class="fx-num">L {{ number_format($factura->total, 2) }}</span></div>
                    </div>
                    <p class="fx-muted mt-3 mb-0">{{ $factura->total_letras }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">

            <div class="fx-card">
                <div class="fx-card-header"><h2>Cliente</h2></div>
                <div class="fx-card-body">
                    <dl class="fx-dl" style="grid-template-columns: 90px 1fr;">
                        <dt>Nombre</dt><dd>{{ $factura->nombre_cliente }}</dd>
                        <dt>RTN</dt><dd class="fx-mono">{{ $factura->rtn_cliente }}</dd>
                        <dt>Dirección</dt><dd>{{ $factura->direccion_cliente }}</dd>
                        @if ($cliente)
                            <dt>Cuenta</dt><dd>{{ $cliente->email }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="fx-card">
                <div class="fx-card-header"><h2>Autorización del SAR</h2></div>
                <div class="fx-card-body">
                    <dl class="fx-dl" style="grid-template-columns: 90px 1fr;">
                        <dt>Emitida</dt><dd>{{ $factura->fecha_emision->format('d/m/Y H:i') }}</dd>
                        <dt>CAI</dt><dd class="fx-mono" style="word-break: break-all;">{{ $cai?->cai }}</dd>
                        <dt>Rango</dt><dd class="fx-mono">{{ $cai?->rango_autorizado_texto }}</dd>
                        <dt>Límite</dt><dd>{{ $cai?->fecha_limite_emision?->format('d/m/Y') }}</dd>
                    </dl>
                </div>
            </div>

            @if ($factura->orden)
                <div class="fx-card">
                    <div class="fx-card-header"><h2>Orden de origen</h2></div>
                    <div class="fx-card-body">
                        <div class="fw-semibold mb-1">{{ $factura->orden->numero }}</div>
                        <div class="fx-muted">Total de la orden: L {{ number_format($factura->orden->total, 2) }}</div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    @unless ($factura->estaAnulada())
        <div class="modal fade" id="modalAnular" tabindex="-1" aria-labelledby="modalAnularTitulo" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('manager.facturas.anular', $factura) }}" class="modal-content">
                    @csrf @method('PATCH')

                    <div class="modal-header">
                        <h5 class="modal-title fs-6 fw-bold" id="modalAnularTitulo">Anular factura {{ $factura->correlativo }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <p class="fx-muted">
                            La factura quedará como anulada y conservará su número: el SAR exige justificar cada correlativo del rango, por eso no se borra ni se reutiliza. Esta acción no se puede deshacer.
                        </p>

                        <label for="motivo_anulacion" class="form-label small">Motivo de la anulación</label>
                        <textarea id="motivo_anulacion" name="motivo_anulacion" rows="3" maxlength="500"
                                  class="form-control @error('motivo_anulacion') is-invalid @enderror"
                                  placeholder="Ej.: Datos del cliente incorrectos, se emitirá una nueva factura." required>{{ old('motivo_anulacion') }}</textarea>
                        @error('motivo_anulacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-ul-outline btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger btn-sm fw-semibold">Anular factura</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($errors->has('motivo_anulacion'))
            @push('scripts')
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        new bootstrap.Modal('#modalAnular').show();
                    });
                </script>
            @endpush
        @endif
    @endunless

@endsection
