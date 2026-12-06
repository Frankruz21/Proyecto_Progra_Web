
@extends('layouts.admin')

@section('title', 'Dashboard | UniLearning')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Resumen general de la plataforma')

@section('content')

{{-- BIENVENIDA --}}
<div class="manager-welcome mb-4">
    <div class="manager-welcome-content">
        <span class="manager-welcome-label">
            <i class="bi bi-stars me-1"></i>
            Panel de administración
        </span>

        <h2>
            ¡Bienvenido, {{ auth()->user()->primer_nombre ?? 'Administrador' }}! 👋
        </h2>

        <p>
            Desde aquí puedes supervisar y gestionar UniLearning.
            Mantén todo funcionando y ayuda a que nuestra comunidad siga creciendo.
        </p>
    </div>

    <div class="manager-welcome-illustration">
        <div class="manager-illustration-circle"></div>
        <i class="bi bi-speedometer2"></i>
        <span class="manager-star star-one">✦</span>
        <span class="manager-star star-two">✧</span>
    </div>
</div>

{{-- ESTADÍSTICAS --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="manager-stat-card">
            <div class="manager-stat-icon stat-blue">
                <i class="bi bi-people-fill"></i>
            </div>

            <div class="manager-stat-label">Usuarios registrados</div>
            <div class="manager-stat-number">
                {{ $estadisticas['usuarios'] }}
            </div>

            <div class="manager-stat-footer">
                <i class="bi bi-person-check me-1"></i>
                Comunidad UniLearning
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="manager-stat-card">
            <div class="manager-stat-icon stat-green">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>

            <div class="manager-stat-label">Cursos publicados</div>
            <div class="manager-stat-number">
                {{ $estadisticas['cursos_publicados'] }}
            </div>

            <div class="manager-stat-footer">
                <i class="bi bi-book me-1"></i>
                Cursos disponibles
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="manager-stat-card">
            <div class="manager-stat-icon stat-petroleum">
                <i class="bi bi-person-video3"></i>
            </div>

            <div class="manager-stat-label">Instructores activos</div>
            <div class="manager-stat-number">
                {{ $estadisticas['instructores_activos'] }}
            </div>

            <div class="manager-stat-footer">
                <i class="bi bi-mortarboard me-1"></i>
                Equipo de instructores
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="manager-stat-card">
            <div class="manager-stat-icon stat-yellow">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <div class="manager-stat-label">Postulaciones pendientes</div>
            <div class="manager-stat-number">
                {{ $estadisticas['postulaciones_pendientes'] }}
            </div>

            <div class="manager-stat-footer">
                <i class="bi bi-clock-history me-1"></i>
                Solicitudes por revisar
            </div>
        </div>
    </div>

</div>


{{-- TOP 5 DE CURSOS MÁS VENDIDOS --}}
<div class="manager-card mb-4">

    <div class="manager-card-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="manager-section-title mb-1">
                Top 5 de cursos más vendidos
            </h3>

            <p class="manager-section-description mb-0">
                Cursos con mayor cantidad de ventas confirmadas.
            </p>
        </div>

        <i class="bi bi-trophy-fill manager-header-icon"></i>
    </div>

    <div class="manager-card-body">

        @forelse ($topCursosVendidos as $index => $curso)
            <div class="manager-activity-item">

                <div class="manager-activity-icon
                    {{ $index === 0 ? 'activity-yellow' : 'activity-blue' }}">
                    @if ($index === 0)
                        <i class="bi bi-trophy-fill"></i>
                    @else
                        <strong>#{{ $index + 1 }}</strong>
                    @endif
                </div>

                <div class="manager-activity-information">
                    <h6>{{ $curso->titulo }}</h6>
                    <p>Posición {{ $index + 1 }} del ranking</p>
                </div>

                <span class="manager-status-badge status-published">
                    {{ $curso->total_ventas }}
                    {{ $curso->total_ventas == 1 ? 'venta' : 'ventas' }}
                </span>

            </div>
        @empty
            <div class="manager-empty-state">
                <i class="bi bi-bar-chart"></i>
                <p>Aún no hay ventas confirmadas de cursos.</p>
            </div>
        @endforelse

    </div>
</div>


{{-- CONTENIDO PRINCIPAL --}}
<div class="row g-4">

    {{-- ACTIVIDAD RECIENTE --}}
    <div class="col-12 col-xl-7">

        <div class="manager-card h-100">

            <div class="manager-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="manager-section-title mb-1">
                        Actividad reciente
                    </h3>
                    <p class="manager-section-description mb-0">
                        Últimos movimientos de la plataforma.
                    </p>
                </div>

                <i class="bi bi-clock-history manager-header-icon"></i>
            </div>

            <div class="manager-card-body">

                {{-- NUEVOS USUARIOS --}}
                <div class="manager-activity-section">
                    <h6 class="manager-subtitle mb-3">
                        <i class="bi bi-person-plus me-2"></i>
                        Nuevos usuarios
                    </h6>

                    @forelse ($ultimosUsuarios as $usuario)
                        <div class="manager-activity-item">

                            <div class="manager-activity-icon activity-blue">
                                <i class="bi bi-person"></i>
                            </div>

                            <div class="manager-activity-information">
                                <h6>
                                    {{ $usuario->primer_nombre }}
                                    {{ $usuario->primer_apellido }}
                                </h6>

                                <p>{{ $usuario->email }}</p>

                                <span>
                                    {{ $usuario->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <span class="manager-role-badge">
                                {{ $usuario->rol->nombre ?? 'Sin rol' }}
                            </span>

                        </div>
                    @empty
                        <div class="manager-empty-state">
                            <i class="bi bi-people"></i>
                            <p>No hay usuarios registrados.</p>
                        </div>
                    @endforelse
                </div>

                <hr class="manager-divider">

                {{-- CURSOS PUBLICADOS --}}
                <div class="manager-activity-section">
                    <h6 class="manager-subtitle mb-3">
                        <i class="bi bi-book me-2"></i>
                        Cursos publicados recientemente
                    </h6>

                    @forelse ($ultimosCursos as $curso)
                        <div class="manager-activity-item">

                            <div class="manager-activity-icon activity-green">
                                <i class="bi bi-journal-bookmark"></i>
                            </div>

                            <div class="manager-activity-information">
                                <h6>{{ $curso->titulo }}</h6>

                                <p>
                                    Publicado:
                                    {{ \Carbon\Carbon::parse($curso->fecha_publicacion)->format('d/m/Y') }}
                                </p>
                            </div>

                            <span class="manager-status-badge status-published">
                                Publicado
                            </span>

                        </div>
                    @empty
                        <div class="manager-empty-state">
                            <i class="bi bi-journal-x"></i>
                            <p>No hay cursos publicados.</p>
                        </div>
                    @endforelse
                </div>

                <hr class="manager-divider">

                {{-- POSTULACIONES --}}
                <div class="manager-activity-section">
                    <h6 class="manager-subtitle mb-3">
                        <i class="bi bi-person-check me-2"></i>
                        Postulaciones recientes
                    </h6>

                    @forelse ($ultimasPostulaciones as $postulacion)
                        <div class="manager-activity-item">

                            <div class="manager-activity-icon activity-yellow">
                                <i class="bi bi-person-workspace"></i>
                            </div>

                            <div class="manager-activity-information">
                                <h6>
                                    {{ $postulacion->primer_nombre }}
                                    {{ $postulacion->primer_apellido }}
                                </h6>

                                <p>{{ $postulacion->especialidad }}</p>

                                <span>
                                    {{ $postulacion->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <span class="manager-status-badge
                                @if($postulacion->estado === 'pendiente') status-pending
                                @elseif($postulacion->estado === 'aprobada') status-approved
                                @else status-rejected
                                @endif">
                                {{ ucfirst($postulacion->estado) }}
                            </span>

                        </div>
                    @empty
                        <div class="manager-empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>No hay postulaciones registradas.</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>

    </div>

    {{-- RESUMEN DE LA PLATAFORMA --}}
    <div class="col-12 col-xl-5">

        <div class="manager-card">

            <div class="manager-card-header">
                <h3 class="manager-section-title mb-1">
                    Resumen de la plataforma
                </h3>

                <p class="manager-section-description mb-0">
                    Distribución general de UniLearning.
                </p>
            </div>

            <div class="manager-card-body">

                {{-- USUARIOS POR ROL --}}
                <h6 class="manager-subtitle mb-3">
                    <i class="bi bi-people me-2"></i>
                    Usuarios por rol
                </h6>

                <div class="manager-summary-item">
                    <div class="manager-summary-icon summary-blue">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="manager-summary-information">
                        <span>Estudiantes</span>
                        <strong>{{ $usuariosPorRol['usuarios'] }}</strong>
                    </div>
                </div>

                <div class="manager-summary-item">
                    <div class="manager-summary-icon summary-green">
                        <i class="bi bi-person-video3"></i>
                    </div>

                    <div class="manager-summary-information">
                        <span>Instructores</span>
                        <strong>{{ $usuariosPorRol['instructores'] }}</strong>
                    </div>
                </div>

                <div class="manager-summary-item">
                    <div class="manager-summary-icon summary-yellow">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div class="manager-summary-information">
                        <span>Administradores</span>
                        <strong>{{ $usuariosPorRol['administradores'] }}</strong>
                    </div>
                </div>

                <hr class="manager-divider">

                {{-- ESTADO DE CURSOS --}}
                <h6 class="manager-subtitle mb-3">
                    <i class="bi bi-journal-text me-2"></i>
                    Estado de los cursos
                </h6>

                <div class="manager-course-summary published-summary">
                    <div>
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Publicados
                    </div>

                    <strong>{{ $estadisticas['cursos_publicados'] }}</strong>
                </div>

                <div class="manager-course-summary draft-summary">
                    <div>
                        <i class="bi bi-pencil-square me-2"></i>
                        En borrador
                    </div>

                    <strong>{{ $cursosBorrador }}</strong>
                </div>

                <div class="manager-platform-message">
                    <i class="bi bi-lightbulb-fill"></i>

                    <div>
                        <strong>Gestión de UniLearning</strong>
                        <p>
                            Supervisa los usuarios, cursos e instructores para mantener
                            la plataforma organizada y actualizada.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection

@push('styles')
<style>

/* BIENVENIDA */
.manager-welcome {
    background: linear-gradient(120deg, #143D60, #27667B);
    border-radius: 18px;
    padding: 32px 35px;
    color: white;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 220px;
}

.manager-welcome-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.manager-welcome-label {
    display: inline-block;
    color: var(--ul-light-green);
    background: rgba(221,235,157,.12);
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 15px;
}

.manager-welcome-content h2 {
    font-size: 29px;
    font-weight: 700;
    margin-bottom: 10px;
}

.manager-welcome-content p {
    color: rgba(255,255,255,.75);
    font-size: 14px;
    margin-bottom: 0;
    line-height: 1.7;
}

.manager-welcome-illustration {
    width: 210px;
    height: 210px;
    position: relative;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 25px;
}

.manager-illustration-circle {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.1);
    position: absolute;
}

.manager-welcome-illustration > i {
    font-size: 105px;
    color: var(--ul-light-green);
    position: relative;
    z-index: 2;
    filter: drop-shadow(0 10px 10px rgba(0,0,0,.15));
}

.manager-star {
    position: absolute;
    color: var(--ul-light-green);
    font-size: 30px;
}

.star-one {
    top: 15px;
    right: 5px;
}

.star-two {
    bottom: 20px;
    left: 5px;
}

/* ESTADÍSTICAS */
.manager-stat-card {
    background: white;
    border: 1px solid #edf0f3;
    border-radius: 15px;
    padding: 20px;
    height: 100%;
    transition: transform .2s ease, box-shadow .2s ease;
}

.manager-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(20,61,96,.07);
}

.manager-stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    margin-bottom: 15px;
}

.stat-blue {
    background: #eaf1f8;
    color: var(--ul-blue);
}

.stat-green {
    background: #edf6e8;
    color: #649346;
}

.stat-petroleum {
    background: #e9f4f5;
    color: var(--ul-petroleum);
}

.stat-yellow {
    background: #fff7df;
    color: #b58b26;
}

.manager-stat-label {
    color: var(--ul-muted);
    font-size: 12px;
    margin-bottom: 5px;
}

.manager-stat-number {
    color: var(--ul-blue);
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 8px;
}

.manager-stat-footer {
    color: #8a96a3;
    font-size: 11px;
}

/* TARJETAS */
.manager-card {
    background: white;
    border: 1px solid #edf0f3;
    border-radius: 15px;
    overflow: hidden;
}

.manager-card-header {
    padding: 22px 24px;
    border-bottom: 1px solid #f0f2f4;
}

.manager-card-body {
    padding: 22px 24px;
}

.manager-section-title {
    color: var(--ul-blue);
    font-size: 16px;
    font-weight: 700;
}

.manager-section-description {
    color: var(--ul-muted);
    font-size: 11px;
}

.manager-header-icon {
    font-size: 23px;
    color: #9ba8b5;
}

.manager-subtitle {
    color: var(--ul-petroleum);
    font-size: 12px;
    font-weight: 700;
}

/* ACTIVIDAD */
.manager-activity-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #f0f2f4;
}

.manager-activity-item:last-child {
    border-bottom: none;
}

.manager-activity-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

.activity-blue {
    background: #e8f0f8;
    color: var(--ul-blue);
}

.activity-green {
    background: #edf6e8;
    color: #649346;
}

.activity-yellow {
    background: #fff7df;
    color: #b58b26;
}

.manager-activity-information {
    flex: 1;
    min-width: 0;
}

.manager-activity-information h6 {
    color: var(--ul-blue);
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 4px;
}

.manager-activity-information p {
    color: var(--ul-muted);
    font-size: 11px;
    margin-bottom: 3px;
}

.manager-activity-information span {
    color: #a0aab4;
    font-size: 10px;
}

.manager-divider {
    border-color: #edf0f3;
    margin: 22px 0;
}

.manager-role-badge,
.manager-status-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 6px 9px;
    border-radius: 20px;
    white-space: nowrap;
}

.manager-role-badge {
    background: #e8f0f8;
    color: var(--ul-blue);
}

.status-published,
.status-approved {
    background: #edf6e8;
    color: #649346;
}

.status-pending {
    background: #fff7df;
    color: #b58b26;
}

.status-rejected {
    background: #fcebea;
    color: #c45151;
}

/* ESTADOS VACÍOS */
.manager-empty-state {
    text-align: center;
    padding: 18px 10px;
    color: var(--ul-muted);
}

.manager-empty-state i {
    font-size: 26px;
    color: #aab5bf;
}

.manager-empty-state p {
    font-size: 12px;
    margin: 8px 0 0;
}

/* RESUMEN */
.manager-summary-item {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
}

.manager-summary-icon {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.summary-blue {
    background: #e8f0f8;
    color: var(--ul-blue);
}

.summary-green {
    background: #edf6e8;
    color: #649346;
}

.summary-yellow {
    background: #fff7df;
    color: #b58b26;
}

.manager-summary-information {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex: 1;
}

.manager-summary-information span {
    color: var(--ul-muted);
    font-size: 12px;
}

.manager-summary-information strong {
    color: var(--ul-blue);
    font-size: 14px;
    font-weight: 700;
}

.manager-course-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 14px;
    border-radius: 11px;
    margin-bottom: 10px;
    font-size: 12px;
}

.manager-course-summary strong {
    font-size: 15px;
    font-weight: 800;
}

.published-summary {
    background: #edf6e8;
    color: #649346;
}

.draft-summary {
    background: #eaf1f8;
    color: var(--ul-blue);
}

.manager-platform-message {
    background: #f0f7e9;
    border-radius: 12px;
    padding: 15px;
    display: flex;
    gap: 12px;
    margin-top: 24px;
}

.manager-platform-message > i {
    color: #77a650;
    font-size: 20px;
}

.manager-platform-message strong {
    font-size: 12px;
    color: var(--ul-blue);
}

.manager-platform-message p {
    font-size: 11px;
    color: #738269;
    margin: 5px 0 0;
    line-height: 1.6;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .manager-welcome {
        padding: 25px;
    }

    .manager-welcome-content h2 {
        font-size: 23px;
    }

    .manager-welcome-illustration {
        display: none;
    }
}

@media (max-width: 576px) {
    .manager-card-header,
    .manager-card-body {
        padding: 17px;
    }

    .manager-activity-item {
        flex-wrap: wrap;
    }

    .manager-role-badge,
    .manager-status-badge {
        margin-left: 54px;
    }
}

</style>
@endpush
