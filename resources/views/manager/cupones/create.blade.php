
@extends('layouts.admin')

@section('title', 'Crear cupón')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('manager.cupones.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Volver a cupones
        </a>
        <h1 class="h3 fw-bold mt-3 mb-1">Crear nuevo cupón</h1>
        <p class="text-muted">Configura un descuento para los cursos de UniLearning.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Información del cupón</h5>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('manager.cupones.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Código del cupón *</label>
                        <input
                            type="text"
                            name="codigo"
                            class="form-control @error('codigo') is-invalid @enderror"
                            value="{{ old('codigo') }}"
                            placeholder="Ejemplo: BIENVENIDO20"
                            maxlength="50"
                            required
                        >
                        @error('codigo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipo de descuento *</label>
                        <select name="tipo_descuento"
                                class="form-select @error('tipo_descuento') is-invalid @enderror"
                                required>
                            <option value="">Selecciona un tipo</option>
                            <option value="porcentaje" @selected(old('tipo_descuento') === 'porcentaje')>
                                Porcentaje (%)
                            </option>
                            <option value="monto" @selected(old('tipo_descuento') === 'monto')>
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
                            value="{{ old('valor') }}"
                            min="0.01"
                            step="0.01"
                            placeholder="Ejemplo: 20"
                            required
                        >
                        @error('valor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Si seleccionas porcentaje, utiliza un valor entre 0 y 100.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Usos máximos</label>
                        <input
                            type="number"
                            name="usos_maximos"
                            class="form-control @error('usos_maximos') is-invalid @enderror"
                            value="{{ old('usos_maximos') }}"
                            min="1"
                            placeholder="Dejar vacío para ilimitados"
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
                            class="form-control @error('fecha_inicio') is-invalid @enderror"
                            value="{{ old('fecha_inicio') }}"
                        >
                        @error('fecha_inicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de vencimiento</label>
                        <input
                            type="date"
                            name="fecha_fin"
                            class="form-control @error('fecha_fin') is-invalid @enderror"
                            value="{{ old('fecha_fin') }}"
                        >
                        @error('fecha_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Estado *</label>
                        <select name="activo" class="form-select" required>
                            <option value="1" @selected(old('activo', '1') == '1')>Activo</option>
                            <option value="0" @selected(old('activo') == '0')>Inactivo</option>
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
                        Guardar cupón
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
