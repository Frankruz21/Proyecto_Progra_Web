
@extends('layouts.admin')

@section('title', 'Gestión de cupones')

@section('content')
<div class="container-fluid py-4">

    {{-- ENCABEZADO --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Gestión de cupones</h1>
            <p class="text-muted mb-0">
                Administra los descuentos disponibles en UniLearning.
            </p>
        </div>

        <a href="{{ route('manager.cupones.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Crear cupón
        </a>
    </div>

    {{-- MENSAJES --}}

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RESUMEN --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total de cupones</div>
                    <div class="fs-3 fw-bold">{{ $cupones->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Cupones activos</div>
                    <div class="fs-3 fw-bold text-success">
                        {{ $cupones->where('activo', true)->count() }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Cupones inactivos</div>
                    <div class="fs-3 fw-bold text-secondary">
                        {{ $cupones->where('activo', false)->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLA DE CUPONES --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Cupones registrados</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Descuento</th>
                            <th>Vigencia</th>
                            <th>Usos</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($cupones as $cupon)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $cupon->codigo }}</span>
                                </td>

                                <td>
                                    @if ($cupon->tipo_descuento === 'porcentaje')
                                        {{ number_format($cupon->valor, 2) }}%
                                    @else
                                        L {{ number_format($cupon->valor, 2) }}
                                    @endif
                                </td>

                                <td>
                                    <small>
                                        {{ $cupon->fecha_inicio?->format('d/m/Y') ?? 'Sin inicio' }}
                                        <br>
                                        {{ $cupon->fecha_fin?->format('d/m/Y') ?? 'Sin vencimiento' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $cupon->usos_actuales }}
                                    /
                                    {{ $cupon->usos_maximos ?? '∞' }}
                                </td>

                                <td>
                                    @if ($cupon->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- ASIGNAR USUARIOS --}}
                                    @if ($cupon->activo)
                                        <a href="{{ route('manager.cupones.asignar', $cupon) }}"
                                        class="btn btn-sm btn-outline-success"
                                        title="Asignar usuarios">
                                            <i class="bi bi-people"></i>
                                        </a>
                                    @endif

                                        {{-- EDITAR --}}
                                        <a href="{{ route('manager.cupones.edit', $cupon) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- ACTIVAR / DESACTIVAR --}}
                                        <form action="{{ route('manager.cupones.estado', $cupon) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $cupon->activo ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                    title="{{ $cupon->activo ? 'Desactivar' : 'Activar' }}"
                                                    onclick="return confirm('¿Deseas cambiar el estado de este cupón?')">

                                                @if ($cupon->activo)
                                                    <i class="bi bi-toggle-on"></i>
                                                @else
                                                    <i class="bi bi-toggle-off"></i>
                                                @endif

                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-ticket-perforated fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Todavía no hay cupones registrados.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
