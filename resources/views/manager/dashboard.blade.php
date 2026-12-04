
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
                            <h2 class="unilearning-title">{{ $estadisticas['usuarios'] }}</h2>
                            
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
                            <h2 class="unilearning-title">{{ $estadisticas['cursos_publicados'] }}</h2>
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
                            <h2 class="unilearning-title">{{ $estadisticas['instructores_activos'] }}</h2>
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
                            <h2 class="unilearning-title">{{ $estadisticas['postulaciones_pendientes'] }}</h2>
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

                    @forelse ($ultimosUsuarios as $usuario)

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <strong>
                                    {{ $usuario->primer_nombre }}
                                    {{ $usuario->primer_apellido }}
                                </strong>

                                <p class="text-muted mb-0">
                                    {{ $usuario->email }}
                                </p>

                                <small class="text-muted">
                                    {{ $usuario->created_at->diffForHumans() }}
                                </small>
                            </div>

                            <span class="badge bg-info text-dark">
                                {{ $usuario->rol->nombre ?? 'Sin rol' }}
                            </span>
                        </div>

                    @empty
                        <p class="text-muted">No hay usuarios registrados.</p>
                    @endforelse

                    <hr>

                    {{-- Últimos cursos --}}
                    <h6 class="unilearning-title mb-3">
                        <i class="bi bi-book me-2"></i>
                        Cursos publicados recientemente
                    </h6>

                    @forelse ($ultimosCursos as $curso)

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <strong>{{ $curso->titulo }}</strong>

                                <p class="text-muted mb-0">
                                    Publicado:
                                    {{ \Carbon\Carbon::parse($curso->fecha_publicacion)->format('d/m/Y') }}
                                </p>
                            </div>

                            <span class="badge bg-success">Publicado</span>
                        </div>

                    @empty
                        <p class="text-muted">No hay cursos publicados.</p>
                    @endforelse

                    <hr>

                    {{-- Últimas postulaciones --}}
                    <h6 class="unilearning-title mb-3">
                        <i class="bi bi-person-check me-2"></i>
                        Postulaciones recientes
                    </h6>

                    @forelse ($ultimasPostulaciones as $postulacion)

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <strong>
                                    {{ $postulacion->primer_nombre }}
                                    {{ $postulacion->primer_apellido }}
                                </strong>

                                <p class="text-muted mb-0">
                                    {{ $postulacion->especialidad }}
                                </p>

                                <small class="text-muted">
                                    {{ $postulacion->created_at->diffForHumans() }}
                                </small>
                            </div>

                            <span class="badge
                                @if($postulacion->estado === 'pendiente') bg-warning text-dark
                                @elseif($postulacion->estado === 'aprobada') bg-success
                                @else bg-danger
                                @endif">
                                {{ ucfirst($postulacion->estado) }}
                            </span>
                        </div>

                    @empty
                        <p class="text-muted">No hay postulaciones registradas.</p>
                    @endforelse
                </div>
            </div>
        </div>


        {{-- Resumen de la plataforma --}}
        <div class="col-lg-5 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Resumen de la plataforma</h5>
                </div>

                <div class="card-body">

                    <h6 class="unilearning-title mb-3">
                        Usuarios por rol
                    </h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Estudiantes</span>
                        <strong>{{ $usuariosPorRol['usuarios'] }}</strong>
                    </div>

                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar" style="width: 0%; background-color: #27667B;"></div>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Instructores</span>
                        <strong>{{ $usuariosPorRol['instructores'] }}</strong>
                    </div>

                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar" style="width: 0%; background-color: #27667B;"></div>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Administradores</span>
                        <strong>{{ $usuariosPorRol['administradores'] }}</strong>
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
                        <strong>{{ $estadisticas['cursos_publicados'] }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>En borrador</span>
                        <strong>{{ $cursosBorrador }}</strong>
                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection
