@extends('layouts.admin')

@section('title', 'Control de correlativos')
@section('page-title', 'Control de correlativos')
@section('page-subtitle', 'Consumo del rango, anulaciones y saltos en la numeración')

@push('styles')
    @include('manager.facturacion._estilos')
@endpush

@section('content')

    @if ($cais->isEmpty())
        <div class="fx-card">
            <div class="fx-empty">
                No hay rangos CAI registrados todavía.
                <a href="{{ route('manager.cai.index') }}">Registrar un CAI</a>
            </div>
        </div>
    @else

        <form method="GET" action="{{ route('manager.reportes.correlativos') }}" class="fx-card fx-filters">
            <div class="fx-card-body">
                <label for="cai_id">CAI a revisar</label>
                <select id="cai_id" name="cai_id" class="form-select" onchange="this.form.submit()">
                    @foreach ($cais as $opcion)
                        <option value="{{ $opcion->id }}" @selected($cai && $cai->id === $opcion->id)>
                            {{ $opcion->cai }} — {{ $opcion->activo ? 'activo' : 'inactivo' }}, límite {{ $opcion->fecha_limite_emision->format('d/m/Y') }}
                        </option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="btn btn-ul btn-sm mt-2">Ver</button></noscript>
            </div>
        </form>

        @if ($cai && $auditoria)

            <div class="fx-strip">
                <div><small>Números autorizados</small><strong>{{ number_format($cai->totalAutorizado()) }}</strong></div>
                <div><small>Facturas emitidas</small><strong>{{ number_format($auditoria['validas']) }}</strong></div>
                <div><small>Facturas anuladas</small><strong>{{ number_format($auditoria['anuladas']) }}</strong></div>
                <div><small>Disponibles</small><strong>{{ number_format($cai->disponibles()) }}</strong></div>
            </div>

            <div class="fx-card">
                <div class="fx-card-header">
                    <h2>Autorización</h2>
                    @include('manager.facturacion._estado', ['estado' => $cai->estado_vigencia])
                </div>
                <div class="fx-card-body">
                    <dl class="fx-dl">
                        <dt>CAI</dt><dd class="fx-mono">{{ $cai->cai }}</dd>
                        <dt>Rango autorizado</dt><dd class="fx-mono">{{ $cai->rango_autorizado_texto }}</dd>
                        <dt>Fecha límite</dt><dd>{{ $cai->fecha_limite_emision->format('d/m/Y') }}</dd>
                        <dt>Último número emitido</dt>
                        <dd class="fx-mono">{{ $cai->emitidos() > 0 ? $cai->formatearCorrelativo($cai->correlativo_actual) : 'Ninguno todavía' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="fx-card">
                <div class="fx-card-header"><h2>Saltos en la numeración</h2></div>
                <div class="fx-card-body">
                    @if (empty($auditoria['saltos']))
                        <div class="d-flex align-items-center gap-2 text-success">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>La numeración es consecutiva: cada número usado tiene su factura.</span>
                        </div>
                    @else
                        <p class="fx-muted">
                            Estos números ya fueron consumidos del rango pero no tienen factura registrada. Cada número debe poder justificarse ante el SAR, así que conviene documentar qué pasó con ellos.
                        </p>
                        <ul class="mb-0">
                            @foreach ($auditoria['saltos'] as [$desde, $hasta])
                                <li class="mb-1">
                                    @if ($desde === $hasta)
                                        <span class="fx-mono">{{ $cai->formatearCorrelativo($desde) }}</span>
                                        <span class="fx-muted">(1 número)</span>
                                    @else
                                        Del <span class="fx-mono">{{ $cai->formatearCorrelativo($desde) }}</span>
                                        al <span class="fx-mono">{{ $cai->formatearCorrelativo($hasta) }}</span>
                                        <span class="fx-muted">({{ $hasta - $desde + 1 }} números)</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="fx-card">
                <div class="fx-card-header">
                    <h2>Facturas anuladas</h2>
                    <span class="fx-muted">{{ $anuladas->count() }}</span>
                </div>

                <div class="table-responsive">
                    <table class="table fx-table align-middle">
                        <thead>
                            <tr>
                                <th>Correlativo</th>
                                <th>Emitida</th>
                                <th>Anulada</th>
                                <th>Anulada por</th>
                                <th>Motivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($anuladas as $factura)
                                <tr>
                                    <td>
                                        <a href="{{ route('manager.facturas.show', $factura) }}" class="fx-mono text-decoration-none">{{ $factura->correlativo }}</a>
                                    </td>
                                    <td>{{ $factura->fecha_emision->format('d/m/Y') }}</td>
                                    <td>{{ $factura->anulada_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                    <td>{{ $factura->anuladaPor?->nombre_completo ?? '—' }}</td>
                                    <td style="max-width: 360px;">{{ $factura->motivo_anulacion ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5"><div class="fx-empty">Este CAI no tiene facturas anuladas.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif

@endsection
