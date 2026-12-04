
@extends('layouts.admin')

@section('title', 'Dashboard | UniLearning')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Resumen general de la plataforma')

@section('content')

    {{-- Bienvenida --}}
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="unilearning-title">
                ¡Bienvenido al panel administrativo!
            </h4>

            <p class="text-muted mb-0">
                Desde aquí puedes supervisar y gestionar la plataforma UniLearning.
            </p>
        </div>
    </div>

    {{-- Estadísticas principales --}}
    <div class="row">

        {{-- Usuarios registrados --}}
        <div class="col-lg-3 col-md-6 col-12 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Usuarios registrados</h6>
                            <h2 class="unilearning-title">0</h2>
                        </div>
                        <i class="bi bi-people fs-1" style="color: #27667B;"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cursos publicados --}}
        <div class="col-lg-3 col-md-6 col-12 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Cursos publicados</h6>
                            <h2 class="unilearning-title">0</h2>
                        </div>
                        <i class="bi bi-book fs-1" style="color: #A0C878;"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Instructores activos --}}
        <div class="col-lg-3 col-md-6 col-12 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Instructores activos</h6>
                            <h2 class="unilearning-title">0</h2>
                        </div>
                        <i class="bi bi-person-video3 fs-1" style="color: #27667B;"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Postulaciones pendientes --}}
        <div class="col-lg-3 col-md-6 col-12 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Postulaciones pendientes</h6>
                            <h2 class="unilearning-title">0</h2>
                        </div>
                        <i class="bi bi-person-plus fs-1" style="color: #A0C878;"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        {{-- Actividad reciente --}}
        <div class="col-lg-7 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Actividad reciente</h5>
                </div>

                <div class="card-body">

                    {{-- Últimos usuarios --}}
                    <h6 class="unilearning-title mb-3">
                        <i class="bi bi-person-plus me-2"></i>
                        Nuevos usuarios
                    </h6>

                    <div class="text-muted mb-4">
                        Aquí aparecerán los últimos usuarios registrados.
                    </div>

                    <hr>

                    {{-- Últimos cursos --}}
                    <h6 class="unilearning-title mb-3">
                        <i class="bi bi-book me-2"></i>
                        Cursos publicados recientemente
                    </h6>

                    <div class="text-muted mb-4">
                        Aquí aparecerán los últimos cursos publicados.
                    </div>

                    <hr>

                    {{-- Últimas postulaciones --}}
                    <h6 class="unilearning-title mb-3">
                        <i class="bi bi-person-check me-2"></i>
                        Postulaciones recientes
                    </h6>

                    <div class="text-muted">
                        Aquí aparecerán las últimas solicitudes de instructor.
                    </div>

                </div>
            </div>
        </div>

        {{-- Resumen de la plataforma --}}
        <div class="col-lg-5 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Resumen de la plataforma</h5>
                </div>

                <div class="card-body">

                    <h6 class="unilearning-title mb-3">
                        Usuarios por rol
                    </h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Estudiantes</span>
                        <strong>0</strong>
                    </div>

                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar" style="width: 0%; background-color: #27667B;"></div>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Instructores</span>
                        <strong>0</strong>
                    </div>

                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar" style="width: 0%; background-color: #A0C878;"></div>
                    </div>

                    <hr>

                    <h6 class="unilearning-title mb-3">
                        Estado de los cursos
                    </h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Publicados</span>
                        <strong>0</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>En borrador</span>
                        <strong>0</strong>
                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection
