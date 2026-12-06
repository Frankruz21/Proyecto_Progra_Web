@extends('layouts.admin')

@section('title', 'Detalle del pago')
@section('page-title', 'Pago #' . $pago->id)
@section('page-subtitle', 'Orden ' . ($pago->orden?->numero ?? $pago->orden_id))

@push('styles')
    @include('manager.facturacion._estilos')
@endpush

@section('content')

    @php
        $orden = $pago->orden;
        $cliente = $orden?->carrito?->user;
        $factura = $orden?->factura;
        $metodos = ['tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia bancaria', 'paypal' => 'PayPal'];
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <a href="{{ route('manager.pagos.index') }}" class="btn btn-ul-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver a pagos
        </a>

        @if ($pago->estado === 'pendiente')
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('manager.pagos.rechazar', $pago) }}"
                      onsubmit="return confirm('¿Rechazar este pago?');">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">Rechazar pago</button>
                </form>

                <form method="POST" action="{{ route('manager.pagos.aprobar', $pago) }}"
                      onsubmit="return confirm('¿Aprobar este pago? Se matriculará al estudiante en los cursos de la orden.');">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-ul">Aprobar pago</button>
                </form>
            </div>
        @endif
    </div>

    <div class="row g-4">

        <div class="col-12 col-xl-8">

            <div class="fx-card">
                <div class="fx-card-header">
                    <h2>Datos del pago</h2>
                    @include('manager.facturacion._estado', ['estado' => $pago->estado])
                </div>
                <div class="fx-card-body">
                    <dl class="fx-dl">
                        <dt>Método</dt>
                        <dd>{{ $metodos[$pago->metodo] ?? ucfirst($pago->metodo) }}</dd>

                        @if ($pago->ultimos_4)
                            <dt>Tarjeta</dt>
                            <dd class="fx-mono">•••• {{ $pago->ultimos_4 }}</dd>
                        @endif

                        <dt>Referencia</dt>
                        <dd class="fx-mono">{{ $pago->referencia ?: '—' }}</dd>

                        <dt>Monto</dt>
                        <dd class="fw-bold">L {{ number_format($pago->monto, 2) }}</dd>

                        <dt>Registrado</dt>
                        <dd>{{ $pago->created_at->format('d/m/Y H:i') }}</dd>

                        <dt>Fecha de pago</dt>
                        <dd>{{ $pago->fecha_pago?->format('d/m/Y H:i') ?? 'Aún sin confirmar' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="fx-card">
                <div class="fx-card-header">
                    <h2>Cursos de la orden {{ $orden?->numero }}</h2>
                </div>

                <div class="table-responsive">
                    <table class="table fx-table">
                        <thead>
                            <tr>
                                <th>Curso</th>
                                <th class="fx-num">Precio</th>
                                <th class="fx-num">Descuento</th>
                                <th class="fx-num">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orden?->detalles ?? [] as $detalle)
                                <tr>
                                    <td>{{ $detalle->curso?->titulo ?? $detalle->curso?->nombre ?? 'Curso #' . $detalle->curso_id }}</td>
                                    <td class="fx-num">L {{ number_format($detalle->precio, 2) }}</td>
                                    <td class="fx-num">L {{ number_format($detalle->descuento, 2) }}</td>
                                    <td class="fx-num">L {{ number_format($detalle->precio - $detalle->descuento, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4"><div class="fx-empty">La orden no tiene cursos.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($orden)
                    <div class="fx-card-body border-top">
                        <div class="fx-totals">
                            <div><span>Subtotal</span><span class="fx-num">L {{ number_format($orden->subtotal, 2) }}</span></div>
                            <div><span>Descuento</span><span class="fx-num">L {{ number_format($orden->descuento, 2) }}</span></div>
                            <div><span>ISV 15%</span><span class="fx-num">L {{ number_format($orden->isv_15, 2) }}</span></div>
                            <div class="fx-total-final"><span>Total</span><span class="fx-num">L {{ number_format($orden->total, 2) }}</span></div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-4">

            <div class="fx-card">
                <div class="fx-card-header"><h2>Cliente</h2></div>
                <div class="fx-card-body">
                    @if ($cliente)
                        <dl class="fx-dl" style="grid-template-columns: 90px 1fr;">
                            <dt>Nombre</dt><dd>{{ $cliente->nombre_completo }}</dd>
                            <dt>Correo</dt><dd>{{ $cliente->email }}</dd>
                            <dt>Teléfono</dt><dd>{{ $cliente->telefono ?: '—' }}</dd>
                        </dl>
                    @else
                        <span class="fx-muted">No se encontró el cliente de esta orden.</span>
                    @endif
                </div>
            </div>

            <div class="fx-card">
                <div class="fx-card-header"><h2>Factura</h2></div>
                <div class="fx-card-body">
                    @if ($factura)
                        <div class="fx-mono mb-1">{{ $factura->correlativo }}</div>
                        <div class="mb-3">@include('manager.facturacion._estado', ['estado' => $factura->estado])</div>
                        <a href="{{ route('manager.facturas.show', $factura) }}" class="btn btn-ul btn-sm w-100">Ver factura</a>
                    @elseif ($pago->estado === 'aprobado')
                        <p class="fx-muted mb-3">Esta orden está pagada y todavía no tiene factura.</p>
                        <button type="button" class="btn btn-ul btn-sm w-100" data-bs-toggle="modal" data-bs-target="#modalFactura">
                            Emitir factura
                        </button>
                    @else
                        <p class="fx-muted mb-0">Podrás emitir la factura cuando haya un pago aprobado.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @if (! $factura && $pago->estado === 'aprobado' && $orden)
        <div class="modal fade" id="modalFactura" tabindex="-1" aria-labelledby="modalFacturaTitulo" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('manager.ordenes.facturar', $orden) }}" class="modal-content">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title fs-6 fw-bold" id="modalFacturaTitulo">Emitir factura de la orden {{ $orden->numero }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <p class="fx-muted">
                            Se usará el siguiente número disponible del CAI activo. Revisa los datos del cliente antes de emitir: una vez emitida, la factura solo se puede anular.
                        </p>

                        <div class="mb-3">
                            <label for="rtn_cliente" class="form-label small">RTN del cliente <span class="text-muted">(opcional)</span></label>
                            <input type="text" id="rtn_cliente" name="rtn_cliente" inputmode="numeric" maxlength="20"
                                   value="{{ old('rtn_cliente', $orden->fiscal_rtn) }}"
                                   class="form-control @error('rtn_cliente') is-invalid @enderror"
                                   placeholder="14 dígitos">
                            @error('rtn_cliente') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Si lo dejas vacío, se factura como consumidor final.</div>
                        </div>

                        <div class="mb-3">
                            <label for="nombre_cliente" class="form-label small">Nombre o razón social</label>
                            <input type="text" id="nombre_cliente" name="nombre_cliente" maxlength="255"
                                   value="{{ old('nombre_cliente', $orden->fiscal_nombre ?: $cliente?->nombre_completo) }}"
                                   class="form-control @error('nombre_cliente') is-invalid @enderror" required>
                            @error('nombre_cliente') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-1">
                            <label for="direccion_cliente" class="form-label small">Dirección</label>
                            <input type="text" id="direccion_cliente" name="direccion_cliente" maxlength="255"
                                   value="{{ old('direccion_cliente', $orden->fiscal_direccion) }}"
                                   class="form-control @error('direccion_cliente') is-invalid @enderror"
                                   placeholder="Ciudad, colonia o barrio" required>
                            @error('direccion_cliente') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-ul-outline btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-ul btn-sm">Emitir factura</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($errors->hasAny(['rtn_cliente', 'nombre_cliente', 'direccion_cliente']))
            @push('scripts')
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        new bootstrap.Modal('#modalFactura').show();
                    });
                </script>
            @endpush
        @endif
    @endif

@endsection
