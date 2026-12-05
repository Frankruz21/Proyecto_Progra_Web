

@extends('layouts.admin')

@section('title', 'Revisar postulación | UniLearning')
@section('page-title', 'Revisión de postulación')
@section('page-subtitle', 'Consulta la información proporcionada por el postulante')

@section('content')

{{-- MENSAJES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-circle-fill mt-1"></i>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- VOLVER --}}
<div class="mb-4">
    <a href="{{ route('manager.postulaciones.index') }}" class="application-back-link">
        <i class="bi bi-arrow-left"></i>
        Volver a postulaciones
    </a>
</div>

{{-- ENCABEZADO --}}
<div class="application-detail-banner mb-4">
    <div class="application-detail-banner-content">
        <span class="application-detail-eyebrow">
            <i class="bi bi-person-badge me-1"></i>
            Solicitud de instructor
        </span>

        <h3>
            {{ $postulacion->primer_nombre }}
            {{ $postulacion->primer_apellido }}
        </h3>

        <p>
            Revisa los datos y la experiencia del postulante antes de tomar una decisión.
        </p>
    </div>

    <div class="application-detail-banner-icon">
        <i class="bi bi-person-check"></i>
    </div>
</div>

<div class="row g-4">

    {{-- INFORMACIÓN DEL POSTULANTE --}}
    <div class="col-lg-8">

        {{-- INFORMACIÓN PERSONAL --}}
        <div class="application-detail-card mb-4">
            <div class="application-detail-card-header">
                <div class="application-detail-icon personal">
                    <i class="bi bi-person-vcard"></i>
                </div>
                <div>
                    <h5>Información personal</h5>
                    <p>Datos de contacto y especialidad</p>
                </div>
            </div>

            <div class="application-detail-card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <span class="application-field-label">Nombre completo</span>
                        <p class="application-field-value">
                            {{ $postulacion->primer_nombre }}
                            {{ $postulacion->segundo_nombre }}
                            {{ $postulacion->primer_apellido }}
                            {{ $postulacion->segundo_apellido }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <span class="application-field-label">Correo electrónico</span>
                        <p class="application-field-value">
                            <i class="bi bi-envelope me-1"></i>
                            {{ $postulacion->email }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <span class="application-field-label">Teléfono</span>
                        <p class="application-field-value">
                            <i class="bi bi-telephone me-1"></i>
                            {{ $postulacion->telefono }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <span class="application-field-label">Especialidad</span>
                        <p class="application-field-value">
                            <i class="bi bi-mortarboard me-1"></i>
                            {{ $postulacion->especialidad }}
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- BIOGRAFÍA --}}
        <div class="application-detail-card mb-4">
            <div class="application-detail-card-header">
                <div class="application-detail-icon biography">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div>
                    <h5>Biografía y experiencia</h5>
                    <p>Información proporcionada por el postulante</p>
                </div>
            </div>

            <div class="application-detail-card-body">
                <p class="application-biography mb-0">{{ $postulacion->biografia }}</p>
            </div>
        </div>

        {{-- CURRÍCULUM --}}
        <div class="application-detail-card mb-4">
            <div class="application-detail-card-header">
                <div class="application-detail-icon curriculum">
                    <i class="bi bi-file-earmark-pdf"></i>
                </div>
                <div>
                    <h5>Currículum</h5>
                    <p>Documento adjunto a la solicitud</p>
                </div>
            </div>

            <div class="application-detail-card-body">
                @if($postulacion->curriculum)
                    <div class="application-cv-box">
                        <div class="application-cv-file">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                            <div>
                                <strong>Currículum del postulante</strong>
                                <small>Documento adjunto</small>
                            </div>
                        </div>

                        <a href="{{ route('manager.postulaciones.curriculum', $postulacion->id) }}"class="btn btn-outline-primary"target="_blank">
                            <i class="bi bi-file-earmark-pdf me-2"></i>
                            Descargar currículum
                        </a>
                    </div>
                @else
                    <div class="application-empty-document">
                        <i class="bi bi-file-earmark-x"></i>
                        <span>No hay un currículum adjunto.</span>
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ESTADO Y ACCIONES --}}
    <div class="col-lg-4">

        {{-- ESTADO --}}
        <div class="application-detail-card mb-4">
            <div class="application-detail-card-header">
                <div class="application-detail-icon status">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div>
                    <h5>Estado de la solicitud</h5>
                    <p>Seguimiento de la revisión</p>
                </div>
            </div>

            <div class="application-detail-card-body">

                <div class="application-status-box">
                    <span class="application-field-label">Estado actual</span>

                    @if($postulacion->estado === 'pendiente')
                        <span class="application-status pending">
                            <i class="bi bi-clock-history"></i>
                            Pendiente
                        </span>
                    @elseif($postulacion->estado === 'aprobada')
                        <span class="application-status approved">
                            <i class="bi bi-check-circle-fill"></i>
                            Aprobada
                        </span>
                    @else
                        <span class="application-status rejected">
                            <i class="bi bi-x-circle-fill"></i>
                            Rechazada
                        </span>
                    @endif
                </div>

                <div class="application-date-item">
                    <i class="bi bi-calendar-plus"></i>
                    <div>
                        <span>Fecha de solicitud</span>
                        <strong>
                            {{ $postulacion->created_at?->format('d/m/Y H:i') }}
                        </strong>
                    </div>
                </div>

                <div class="application-date-item">
                    <i class="bi bi-calendar-check"></i>
                    <div>
                        <span>Fecha de revisión</span>
                        <strong>
                            {{ $postulacion->fecha_revision
                                ? \Carbon\Carbon::parse($postulacion->fecha_revision)->format('d/m/Y H:i')
                                : 'Sin revisar' }}
                        </strong>
                    </div>
                </div>

            </div>
        </div>

        {{-- ACCIONES --}}
        @if($postulacion->estado === 'pendiente')

            <div class="application-detail-card mb-4">
                <div class="application-detail-card-header">
                    <div class="application-detail-icon actions">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h5>Resolver postulación</h5>
                        <p>Selecciona una acción</p>
                    </div>
                </div>

                <div class="application-detail-card-body">

                    {{-- APROBAR --}}
                    <form
                        action="{{ route('manager.postulaciones.aprobar', $postulacion->id) }}"
                        method="POST"
                        onsubmit="return confirm('¿Estás seguro de que deseas aprobar esta postulación? El usuario pasará a tener el rol de Instructor.')"
                        class="mb-3"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="application-action-button approve">
                            <i class="bi bi-check-circle"></i>
                            Aprobar postulación
                        </button>
                    </form>

                    <div class="application-action-divider">
                        <span>O rechazar solicitud</span>
                    </div>

                    {{-- RECHAZAR --}}
                    <form
                        action="{{ route('manager.postulaciones.rechazar', $postulacion->id) }}"
                        method="POST"
                        onsubmit="return confirm('¿Estás seguro de que deseas rechazar esta postulación?')"
                    >
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="observaciones" class="application-form-label">
                                Motivo del rechazo
                            </label>

                            <textarea
                                name="observaciones"
                                id="observaciones"
                                class="form-control application-textarea @error('observaciones') is-invalid @enderror"
                                rows="4"
                                placeholder="Explica por qué se rechaza la postulación..."
                                required
                            >{{ old('observaciones') }}</textarea>

                            @error('observaciones')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="application-action-button reject">
                            <i class="bi bi-x-circle"></i>
                            Rechazar postulación
                        </button>
                    </form>

                </div>
            </div>

        @endif

        {{-- OBSERVACIONES --}}
        @if($postulacion->observaciones)
            <div class="application-detail-card mb-4">
                <div class="application-detail-card-header">
                    <div class="application-detail-icon observations">
                        <i class="bi bi-chat-left-text"></i>
                    </div>
                    <div>
                        <h5>Observaciones</h5>
                        <p>Comentario de la revisión</p>
                    </div>
                </div>

                <div class="application-detail-card-body">
                    <p class="application-observations mb-0">{{ $postulacion->observaciones }}</p>
                </div>
            </div>
        @endif

    </div>
</div>

@endsection

@push('styles')
<style>
    .application-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #27667B;
        text-decoration: none;
        font-size: .9rem;
        font-weight: 600;
        transition: color .2s ease;
    }

    .application-back-link:hover {
        color: #143D60;
    }

    .application-detail-banner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
        min-height: 175px;
        padding: 30px 35px;
        border-radius: 18px;
        color: white;
        background: linear-gradient(115deg, #143D60 0%, #27667B 100%);
    }

    .application-detail-banner::before,
    .application-detail-banner::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        pointer-events: none;
    }

    .application-detail-banner::before {
        width: 230px;
        height: 230px;
        right: 80px;
        top: -125px;
    }

    .application-detail-banner::after {
        width: 170px;
        height: 170px;
        right: -45px;
        bottom: -100px;
    }

    .application-detail-banner-content {
        position: relative;
        z-index: 1;
    }

    .application-detail-eyebrow {
        display: inline-block;
        margin-bottom: 10px;
        color: #DDEB9D;
        font-size: .78rem;
        font-weight: 600;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .application-detail-banner h3 {
        margin: 0 0 8px;
        font-size: 1.55rem;
        font-weight: 700;
    }

    .application-detail-banner p {
        margin: 0;
        color: rgba(255,255,255,.8);
        font-size: .9rem;
    }

    .application-detail-banner-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 90px;
        height: 90px;
        margin-right: 25px;
        border-radius: 24px;
        background: rgba(255,255,255,.12);
        color: #DDEB9D;
        font-size: 3rem;
    }

    .application-detail-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #edf0f3;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(20,61,96,.035);
    }

    .application-detail-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 19px 21px;
        border-bottom: 1px solid #edf0f3;
    }

    .application-detail-card-header h5 {
        margin: 0 0 3px;
        color: #143D60;
        font-size: .98rem;
        font-weight: 700;
    }

    .application-detail-card-header p {
        margin: 0;
        color: #8a98a5;
        font-size: .78rem;
    }

    .application-detail-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        font-size: 1.15rem;
    }

    .application-detail-icon.personal {
        color: #27667B;
        background: #e9f4f5;
    }

    .application-detail-icon.biography {
        color: #668f3f;
        background: #edf6e8;
    }

    .application-detail-icon.curriculum {
        color: #bd7651;
        background: #fff1e9;
    }

    .application-detail-icon.status {
        color: #27667B;
        background: #eaf1f8;
    }

    .application-detail-icon.actions {
        color: #668f3f;
        background: #edf6e8;
    }

    .application-detail-icon.observations {
        color: #987a35;
        background: #fff7df;
    }

    .application-detail-card-body {
        padding: 22px;
    }

    .application-field-label {
        display: block;
        margin-bottom: 6px;
        color: #8996a2;
        font-size: .76rem;
        font-weight: 600;
    }

    .application-field-value {
        margin: 0;
        color: #34495e;
        font-size: .9rem;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .application-field-value i {
        color: #7d9aaa;
    }

    .application-biography,
    .application-observations {
        color: #526273;
        font-size: .9rem;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .application-cv-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px;
        border: 1px solid #edf0f3;
        border-radius: 12px;
        background: #fafcfd;
    }

    .application-cv-file {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .application-cv-file > i {
        color: #d46b62;
        font-size: 2rem;
    }

    .application-cv-file strong,
    .application-cv-file small {
        display: block;
    }

    .application-cv-file strong {
        color: #34495e;
        font-size: .86rem;
    }

    .application-cv-file small {
        margin-top: 3px;
        color: #8996a2;
        font-size: .75rem;
    }

    .application-cv-button {
        flex-shrink: 0;
        padding: 9px 13px;
        border: 1px solid #d9e5ee;
        border-radius: 9px;
        color: #27667B;
        background: #fff;
        text-decoration: none;
        font-size: .8rem;
        font-weight: 600;
        transition: all .2s ease;
    }

    .application-cv-button:hover {
        color: #fff;
        border-color: #27667B;
        background: #27667B;
    }

    .application-empty-document {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #8996a2;
        font-size: .85rem;
    }

    .application-empty-document i {
        font-size: 1.3rem;
    }

    .application-status-box {
        padding: 14px;
        margin-bottom: 20px;
        border-radius: 11px;
        background: #f8fafb;
    }

    .application-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: .8rem;
        font-weight: 700;
    }

    .application-status.pending {
        color: #987329;
        background: #fff3d5;
    }

    .application-status.approved {
        color: #4f7d35;
        background: #edf6e8;
    }

    .application-status.rejected {
        color: #b64e4e;
        background: #fcecec;
    }

    .application-date-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #edf0f3;
    }

    .application-date-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .application-date-item > i {
        margin-top: 2px;
        color: #7293a5;
        font-size: 1.05rem;
    }

    .application-date-item span,
    .application-date-item strong {
        display: block;
    }

    .application-date-item span {
        margin-bottom: 4px;
        color: #8996a2;
        font-size: .76rem;
    }

    .application-date-item strong {
        color: #34495e;
        font-size: .83rem;
        font-weight: 600;
    }

    .application-action-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 11px 15px;
        border: 0;
        border-radius: 9px;
        font-size: .86rem;
        font-weight: 600;
        transition: all .2s ease;
    }

    .application-action-button.approve {
        color: #fff;
        background: #67964b;
    }

    .application-action-button.approve:hover {
        background: #527e3b;
        transform: translateY(-1px);
    }

    .application-action-button.reject {
        color: #fff;
        background: #c45e5e;
    }

    .application-action-button.reject:hover {
        background: #a94a4a;
        transform: translateY(-1px);
    }

    .application-action-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 19px 0;
        color: #a0aab3;
        font-size: .73rem;
    }

    .application-action-divider::before,
    .application-action-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #edf0f3;
    }

    .application-form-label {
        display: block;
        margin-bottom: 8px;
        color: #526273;
        font-size: .82rem;
        font-weight: 600;
    }

    .application-textarea {
        border-color: #e3e9ed;
        border-radius: 9px;
        font-size: .84rem;
        resize: vertical;
    }

    .application-textarea:focus {
        border-color: #7fa8b5;
        box-shadow: 0 0 0 .2rem rgba(39,102,123,.1);
    }

    @media (max-width: 767px) {
        .application-detail-banner {
            min-height: 150px;
            padding: 24px;
        }

        .application-detail-banner h3 {
            font-size: 1.25rem;
        }

        .application-detail-banner-icon {
            width: 60px;
            height: 60px;
            margin-right: 0;
            border-radius: 17px;
            font-size: 2rem;
        }

        .application-detail-card-body {
            padding: 18px;
        }

        .application-cv-box {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 420px) {
        .application-detail-banner-icon {
            display: none;
        }
    }
</style>
@endpush

