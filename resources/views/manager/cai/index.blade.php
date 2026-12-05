@extends('layouts.admin')

@section('title', 'Rangos CAI')
@section('page-title', 'Rangos CAI')
@section('page-subtitle', 'Autorizaciones de impresión del SAR y consumo de la numeración')

@push('styles')
    @include('manager.facturacion._estilos')
@endpush

@section('content')

    @foreach ($alertas as $alerta)
        <div class="alert alert-{{ $alerta['nivel'] }} d-flex align-items-start gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
            <div>{{ $alerta['texto'] }}</div>
        </div>
    @endforeach

    <div class="fx-card">
        <div class="fx-card-header">
            <h2>Registrar rango autorizado</h2>
            <button class="btn btn-ul btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#formCai"
                    aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="formCai">
                Nuevo CAI
            </button>
        </div>

        <div class="collapse {{ $errors->any() ? 'show' : '' }}" id="formCai">
            <form method="POST" action="{{ route('manager.cai.store') }}" class="fx-card-body">
                @csrf

                <p class="fx-muted">
                    Copia los datos tal como aparecen en la autorización que emitió el SAR. Las facturas se numeran como
                    establecimiento-punto de emisión-01-número (ej. 000-001-01-00000001).
                </p>

                <div class="row g-3">
                    <div class="col-12 col-lg-6">
                        <label for="cai" class="form-label small">CAI</label>
                        <input type="text" id="cai" name="cai" value="{{ old('cai') }}" maxlength="40"
                               class="form-control fx-mono @error('cai') is-invalid @enderror"
                               placeholder="XXXXXX-XXXXXX-XXXXXX-XXXXXX-XXXXXX-XX" autocomplete="off" required>
                        @error('cai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-6 col-lg-3">
                        <label for="establecimiento" class="form-label small">Establecimiento</label>
                        <input type="text" id="establecimiento" name="establecimiento" value="{{ old('establecimiento', '000') }}"
                               maxlength="3" inputmode="numeric"
                               class="form-control fx-mono @error('establecimiento') is-invalid @enderror" required>
                        @error('establecimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-6 col-lg-3">
                        <label for="punto_emision" class="form-label small">Punto de emisión</label>
                        <input type="text" id="punto_emision" name="punto_emision" value="{{ old('punto_emision', '001') }}"
                               maxlength="3" inputmode="numeric"
                               class="form-control fx-mono @error('punto_emision') is-invalid @enderror" required>
                        @error('punto_emision') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-6 col-lg-3">
                        <label for="rango_inicial" class="form-label small">Rango inicial</label>
                        <input type="number" id="rango_inicial" name="rango_inicial" value="{{ old('rango_inicial', 1) }}" min="1" max="99999999"
                               class="form-control @error('rango_inicial') is-invalid @enderror" required>
                        @error('rango_inicial') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-6 col-lg-3">
                        <label for="rango_final" class="form-label small">Rango final</label>
                        <input type="number" id="rango_final" name="rango_final" value="{{ old('rango_final') }}" min="1" max="99999999"
                               class="form-control @error('rango_final') is-invalid @enderror" required>
                        @error('rango_final') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-lg-3">
                        <label for="fecha_limite_emision" class="form-label small">Fecha límite de emisión</label>
                        <input type="date" id="fecha_limite_emision" name="fecha_limite_emision" value="{{ old('fecha_limite_emision') }}"
                               class="form-control @error('fecha_limite_emision') is-invalid @enderror" required>
                        @error('fecha_limite_emision') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 col-lg-3 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input type="hidden" name="activo" value="0">
                            <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1" @checked(old('activo'))>
                            <label class="form-check-label small" for="activo">Activar ahora (desactiva el actual)</label>
                        </div>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-ul btn-sm">Guardar CAI</button>
                    <button type="button" class="btn btn-ul-outline btn-sm" data-bs-toggle="collapse" data-bs-target="#formCai">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="fx-card">
        <div class="fx-card-header">
            <h2>Autorizaciones registradas</h2>
            <a href="{{ route('manager.reportes.correlativos') }}" class="btn btn-ul-outline btn-sm">Control de correlativos</a>
        </div>

        <div class="table-responsive">
            <table class="table fx-table align-middle">
                <thead>
                    <tr>
                        <th>CAI</th>
                        <th>Rango autorizado</th>
                        <th>Consumo</th>
                        <th>Vigencia</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rangos as $rango)
                        @php
                            $uso = $rango->porcentaje_uso;
                            $dias = $rango->diasParaVencer();
                        @endphp
                        <tr>
                            <td>
                                <div class="fx-mono" style="max-width: 250px; word-break: break-all;">{{ $rango->cai }}</div>
                                <div class="fx-muted fx-mono">{{ substr($rango->formatearCorrelativo(0), 0, 10) }}</div>
                            </td>
                            <td class="fx-mono">
                                {{ sprintf('%08d', $rango->rango_inicial) }} – {{ sprintf('%08d', $rango->rango_final) }}
                                <div class="fx-muted">Último emitido: {{ $rango->emitidos() > 0 ? sprintf('%08d', $rango->correlativo_actual) : 'ninguno' }}</div>
                            </td>
                            <td style="min-width: 170px;">
                                <div class="fx-progress {{ $uso >= 100 ? 'is-full' : ($uso >= 90 ? 'is-high' : '') }}"
                                     role="progressbar" aria-valuenow="{{ $uso }}" aria-valuemin="0" aria-valuemax="100"
                                     aria-label="Consumo del rango">
                                    <span style="width: {{ min(100, $uso) }}%"></span>
                                </div>
                                <div class="fx-muted mt-1">
                                    {{ $rango->emitidos() }} de {{ $rango->totalAutorizado() }} usadas · {{ $rango->disponibles() }} disponibles
                                </div>
                            </td>
                            <td>
                                {{ $rango->fecha_limite_emision->format('d/m/Y') }}
                                <div class="fx-muted">
                                    @if ($dias < 0) Venció hace {{ abs($dias) }} {{ abs($dias) === 1 ? 'día' : 'días' }}
                                    @elseif ($dias === 0) Vence hoy
                                    @else Faltan {{ $dias }} {{ $dias === 1 ? 'día' : 'días' }}
                                    @endif
                                </div>
                            </td>
                            <td>@include('manager.facturacion._estado', ['estado' => $rango->estado_vigencia])</td>
                            <td class="text-end text-nowrap">
                                @if ($rango->activo || (! $rango->estaVencido() && ! $rango->estaAgotado()))
                                    <form method="POST" action="{{ route('manager.cai.toggle', $rango) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-ul-outline">
                                            {{ $rango->activo ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
                                @endif

                                @if ($rango->facturas_count === 0)
                                    <form method="POST" action="{{ route('manager.cai.destroy', $rango) }}" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar este rango CAI?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="fx-empty">
                                    Todavía no hay ningún CAI registrado. Sin uno activo no se pueden emitir facturas.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
