
@extends('layouts.admin')

@section('title', 'Postulaciones | UniLearning')
@section('page-title', 'Postulaciones de instructores')
@section('page-subtitle', 'Revisa las solicitudes de los usuarios que desean convertirse en instructores')

@section('content')

{{-- MENSAJES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show manager-alert" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show manager-alert" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ENCABEZADO --}}
<div class="applications-welcome mb-4">
    <div class="applications-welcome-content">
        <span class="applications-welcome-label">
            <i class="bi bi-person-workspace me-1"></i>
            Gestión académica
        </span>

        <h2>Solicitudes de instructores</h2>

        <p>
            Conoce a los profesionales que desean formar parte de UniLearning.
            Revisa sus perfiles y evalúa sus solicitudes para incorporarlos
            a nuestra comunidad de instructores.
        </p>
    </div>

    <div class="applications-welcome-icon">
        <i class="bi bi-person-check-fill"></i>
    </div>
</div>

{{-- FILTROS --}}
<div class="manager-applications-card mb-4">

    <div class="manager-applications-header">
        <div>
            <h3>
                <i class="bi bi-funnel-fill me-2"></i>
                Buscar postulaciones
            </h3>

            <p>Filtra las solicitudes por nombre, correo o estado.</p>
        </div>
    </div>

    <div class="applications-filter-body">
        <form action="{{ route('manager.postulaciones.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                {{-- BUSCADOR --}}
                <div class="col-md-6">
                    <label class="application-filter-label">
                        Buscar postulante
                    </label>

                    <div class="application-input-group">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Nombre o correo electrónico..."
                            value="{{ request('buscar') }}"
                        >
                    </div>
                </div>

                {{-- ESTADO --}}
                <div class="col-md-3">
                    <label class="application-filter-label">
                        Estado de la solicitud
                    </label>

                    <select name="estado" class="form-select application-filter-control">
                        <option value="">Todos los estados</option>

                        <option value="pendiente" @selected(request('estado') === 'pendiente')>
                            Pendientes
                        </option>

                        <option value="aprobada" @selected(request('estado') === 'aprobada')>
                            Aprobadas
                        </option>

                        <option value="rechazada" @selected(request('estado') === 'rechazada')>
                            Rechazadas
                        </option>
                    </select>
                </div>

                {{-- BOTONES --}}
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="application-filter-button">
                            <i class="bi bi-search"></i>
                            Buscar
                        </button>

                        <a
                            href="{{ route('manager.postulaciones.index') }}"
                            class="application-clear-button"
                            title="Limpiar filtros"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- TABLA --}}
<div class="manager-applications-card">

    <div class="manager-applications-header">
        <div>
            <h3>
                <i class="bi bi-clipboard-check-fill me-2"></i>
                Solicitudes recibidas
            </h3>

            <p>
                Revisa la información y el estado de cada postulación.
            </p>
        </div>

        <div class="applications-count">
            <i class="bi bi-inbox-fill me-2"></i>
            {{ $postulaciones->total() }} solicitudes
        </div>
    </div>

    <div class="table-responsive">
        <table class="table manager-applications-table align-middle mb-0">

            <thead>
                <tr>
                    <th class="ps-4">Postulante</th>
                    <th>Especialidad</th>
                    <th>Fecha de solicitud</th>
                    <th>Estado</th>
                    <th class="text-center pe-4">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($postulaciones as $postulacion)

                    @php
                        $nombrePostulante = trim(implode(' ', array_filter([
                            $postulacion->primer_nombre,
                            $postulacion->segundo_nombre,
                            $postulacion->primer_apellido,
                            $postulacion->segundo_apellido,
                        ])));
                    @endphp

                    <tr>

                        {{-- POSTULANTE --}}
                        <td class="ps-4 application-person-cell">
                            <div class="application-person">
                                <div class="application-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div class="application-person-information">
                                    <span>{{ $nombrePostulante }}</span>
                                    <small>{{ $postulacion->email }}</small>
                                </div>
                            </div>
                        </td>

                        {{-- ESPECIALIDAD --}}
                        <td>
                            <span class="application-specialty">
                                <i class="bi bi-mortarboard me-1"></i>
                                {{ $postulacion->especialidad }}
                            </span>
                        </td>

                        {{-- FECHA --}}
                        <td class="application-date">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $postulacion->created_at?->format('d/m/Y') }}
                        </td>

                        {{-- ESTADO --}}
                        <td>
                            @if($postulacion->estado === 'pendiente')
                                <span class="application-status status-pending">
                                    <i class="bi bi-clock-fill"></i>
                                    Pendiente
                                </span>
                            @elseif($postulacion->estado === 'aprobada')
                                <span class="application-status status-approved">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Aprobada
                                </span>
                            @else
                                <span class="application-status status-rejected">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Rechazada
                                </span>
                            @endif
                        </td>

                        {{-- ACCIONES --}}
                        <td class="text-center pe-4">
                            <a
                                href="{{ route('manager.postulaciones.show', $postulacion->id) }}"
                                class="application-review-button"
                            >
                                <i class="bi bi-eye"></i>
                                Revisar
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            <div class="applications-empty-state">
                                <div class="applications-empty-icon">
                                    <i class="bi bi-inbox"></i>
                                </div>

                                <h5>No se encontraron postulaciones</h5>

                                <p>
                                    No hay solicitudes que coincidan con los filtros seleccionados.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

    {{-- PAGINACIÓN --}}
    @if($postulaciones->hasPages())
        <div class="manager-applications-footer">
            <small>
                Mostrando {{ $postulaciones->firstItem() }} a {{ $postulaciones->lastItem() }}
                de {{ $postulaciones->total() }} postulaciones
            </small>

            {{ $postulaciones->links() }}
        </div>
    @endif

</div>

@endsection

@push('styles')
<style>

/* ENCABEZADO */
.applications-welcome {
    background: linear-gradient(120deg, #143D60, #27667B);
    border-radius: 18px;
    padding: 28px 32px;
    color: white;
    min-height: 185px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
}

.applications-welcome-content {
    max-width: 650px;
}

.applications-welcome-label {
    display: inline-block;
    background: rgba(221,235,157,.12);
    color: #DDEB9D;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 12px;
}

.applications-welcome h2 {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 8px;
}

.applications-welcome p {
    color: rgba(255,255,255,.75);
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 0;
}

.applications-welcome-icon {
    width: 145px;
    height: 145px;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 25px;
    flex-shrink: 0;
}

.applications-welcome-icon i {
    font-size: 75px;
    color: #DDEB9D;
}

/* ALERTAS */
.manager-alert {
    border: none;
    border-radius: 12px;
    font-size: 13px;
}

/* TARJETAS */
.manager-applications-card {
    background: white;
    border: 1px solid #edf0f3;
    border-radius: 15px;
    overflow: hidden;
}

.manager-applications-header {
    padding: 21px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    border-bottom: 1px solid #f0f2f4;
}

.manager-applications-header h3 {
    color: #143D60;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 5px;
}

.manager-applications-header h3 i {
    color: #27667B;
}

.manager-applications-header p {
    color: #84919e;
    font-size: 11px;
    margin-bottom: 0;
}

.applications-count {
    background: #eaf1f8;
    color: #143D60;
    border-radius: 10px;
    padding: 9px 13px;
    font-size: 11px;
    font-weight: 700;
}

/* FILTROS */
.applications-filter-body {
    padding: 22px 24px;
}

.application-filter-label {
    display: block;
    color: #27667B;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 8px;
}

.application-filter-control {
    border: 1px solid #e4e9ee;
    border-radius: 9px;
    color: #566575;
    font-size: 12px;
    padding: 10px 12px;
    min-height: 40px;
    box-shadow: none !important;
}

.application-filter-control:focus {
    border-color: #27667B;
}

.application-input-group {
    position: relative;
}

.application-input-group > i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ba8b5;
    font-size: 13px;
    z-index: 2;
}

.application-input-group .form-control {
    padding-left: 36px;
    min-height: 40px;
    border: 1px solid #e4e9ee;
    border-radius: 9px;
    font-size: 12px;
    box-shadow: none;
}

.application-input-group .form-control:focus {
    border-color: #27667B;
}

.application-filter-button {
    background: #143D60;
    color: white;
    border: none;
    border-radius: 9px;
    min-height: 40px;
    padding: 0 13px;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex: 1;
    transition: background .2s ease;
}

.application-filter-button:hover {
    background: #27667B;
    color: white;
}

.application-clear-button {
    width: 40px;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f2f4;
    color: #778391;
    border-radius: 9px;
    text-decoration: none;
    transition: all .2s ease;
}

.application-clear-button:hover {
    background: #e2e8ee;
    color: #143D60;
}

/* TABLA */
.manager-applications-table {
    min-width: 850px;
}

.manager-applications-table thead th {
    background: #f7f9fb;
    color: #748392;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    padding: 15px 12px;
    border-bottom: 1px solid #edf0f3;
    white-space: nowrap;
}

.manager-applications-table tbody td {
    padding: 15px 12px;
    border-bottom: 1px solid #f0f2f4;
    color: #566575;
    font-size: 12px;
    vertical-align: middle;
}

.manager-applications-table tbody tr:last-child td {
    border-bottom: none;
}

.manager-applications-table tbody tr {
    transition: background .2s ease;
}

.manager-applications-table tbody tr:hover {
    background: #fafcfd;
}

/* POSTULANTE */
.application-person-cell {
    min-width: 250px;
}

.application-person {
    display: flex;
    align-items: center;
    gap: 11px;
}

.application-avatar {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: #eaf1f8;
    color: #143D60;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.application-person-information {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}

.application-person-information span {
    color: #143D60;
    font-size: 12px;
    font-weight: 700;
}

.application-person-information small {
    color: #8995a1;
    font-size: 10px;
    overflow-wrap: anywhere;
}

/* ESPECIALIDAD */
.application-specialty {
    display: inline-block;
    background: #e9f4f5;
    color: #27667B;
    padding: 7px 10px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 600;
}

.application-date {
    color: #84919e !important;
    font-size: 11px !important;
    white-space: nowrap;
}

/* ESTADOS */
.application-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-pending {
    background: #fff7df;
    color: #b58b26;
}

.status-approved {
    background: #edf6e8;
    color: #649346;
}

.status-rejected {
    background: #fcebea;
    color: #bd5555;
}

/* REVISAR */
.application-review-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    background: #eaf1f8;
    color: #143D60;
    border-radius: 9px;
    padding: 8px 12px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: all .2s ease;
    white-space: nowrap;
}

.application-review-button:hover {
    background: #143D60;
    color: white;
    transform: translateY(-2px);
}

/* ESTADO VACÍO */
.applications-empty-state {
    text-align: center;
    padding: 55px 20px;
}

.applications-empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 15px;
    border-radius: 18px;
    background: #eaf1f8;
    color: #27667B;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.applications-empty-state h5 {
    color: #143D60;
    font-size: 14px;
    font-weight: 700;
}

.applications-empty-state p {
    color: #8995a1;
    font-size: 12px;
    margin-bottom: 0;
}

/* PAGINACIÓN */
.manager-applications-footer {
    padding: 17px 24px;
    border-top: 1px solid #f0f2f4;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.manager-applications-footer small {
    color: #84919e;
    font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .applications-welcome {
        padding: 23px;
    }

    .applications-welcome h2 {
        font-size: 21px;
    }

    .applications-welcome-icon {
        display: none;
    }

    .manager-applications-header,
    .applications-filter-body {
        padding: 18px;
    }

    .manager-applications-footer {
        padding: 15px 18px;
    }
}

</style>
@endpush
