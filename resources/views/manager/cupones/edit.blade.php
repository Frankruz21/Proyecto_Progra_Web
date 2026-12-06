
@extends('layouts.admin')

@section('title', 'Editar cupón')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('manager.cupones.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Volver a cupones
        </a>

        <h1 class="h3 fw-bold mt-3 mb-1">Editar cupón</h1>
        <p class="text-muted">Modifica la configuración de este descuento.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                Cupón: {{ $cupones->codigo }}
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('manager.cupones.update', $cupones) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Código *</label>
                        <input
                            type="text"
                            name="codigo"
                            class="form-control @error('codigo') is-invalid @enderror"
                            value="{{ old('codigo', $cupones->codigo) }}"
                            maxlength="50"
                            required
                        >
                        @error('codigo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipo de descuento *</label>
                        <select
                            name="tipo_descuento"
                            class="form-select @error('tipo_descuento') is-invalid @enderror"
                            required
                        >
                            <option value="porcentaje"
                                @selected(old('tipo_descuento', $cupones->tipo_descuento) === 'porcentaje')>
                                Porcentaje (%)
                            </option>

                            <option value="monto"
                                @selected(old('tipo_descuento', $cupones->tipo_descuento) === 'monto')>
                                Monto fijo (L)
                            </option>
                        </select>
                        @error('tipo_descuento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Valor del descuento *</label>
                        <input
                            type="number"
                            name="valor"
                            class="form-control @error('valor') is-invalid @enderror"
                            value="{{ old('valor', $cupones->valor) }}"
                            min="0.01"
                            step="0.01"
                            required
                        >
                        @error('valor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Usos máximos</label>
                        <input
                            type="number"
                            name="usos_maximos"
                            class="form-control @error('usos_maximos') is-invalid @enderror"
                            value="{{ old('usos_maximos', $cupones->usos_maximos) }}"
                            min="1"
                        >
                        @error('usos_maximos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de inicio</label>
                        <input
                            type="date"
                            name="fecha_inicio"
                            class="form-control"
                            value="{{ old('fecha_inicio', $cupones->fecha_inicio?->format('Y-m-d')) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de vencimiento</label>
                        <input
                            type="date"
                            name="fecha_fin"
                            class="form-control"
                            value="{{ old('fecha_fin', $cupones->fecha_fin?->format('Y-m-d')) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Estado *</label>
                        <select name="activo" class="form-select" required>
                            <option value="1"
                                @selected((string) old('activo', (int) $cupones->activo) === '1')>
                                Activo
                            </option>

                            <option value="0"
                                @selected((string) old('activo', (int) $cupones->activo) === '0')>
                                Inactivo
                            </option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('manager.cupones.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>
                        Actualizar cupón
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
