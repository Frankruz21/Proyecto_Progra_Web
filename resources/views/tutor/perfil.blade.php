@extends('layouts.tutor')
@section('page-hero') @endsection

@section('title', 'Mi Perfil - Tutor')
@section('page-title', 'Mi perfil')
@section('active-perfil-instructor', 'active')

@section('content')
<div class="row">
    {{-- Banner de Bienvenida --}}
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, var(--unilearning-blue), var(--unilearning-petroleum)); color: white;">
            <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-4">
                    {{-- Avatar Grande --}}
                    @if(auth()->user()->fotografia)
                        <img src="{{ asset('storage/' . auth()->user()->fotografia) }}" 
                             alt="Avatar" class="rounded-circle border border-3 border-white shadow" 
                             style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="rounded-circle border border-3 border-white shadow d-flex align-items-center justify-content-center text-white" 
                             style="width: 100px; height: 100px; background-color: var(--unilearning-green); font-size: 2.5rem; font-weight: bold;">
                            {{ strtoupper(substr(auth()->user()->primer_nombre, 0, 1)) }}
                        </div>
                    @endif
                    
                    <div>
                        <h3 class="mb-1 fw-bold text-white">
                            ¡Hola, {{ auth()->user()->primer_nombre }} {{ auth()->user()->primer_apellido }}!
                        </h3>
                        <p class="mb-2 text-white-50">Este es tu espacio personal dentro de UniLearning.</p>
                        <span class="badge rounded-pill" style="background-color: var(--unilearning-light-green); color: var(--unilearning-blue);">
                            <i class="bi bi-mortarboard-fill me-1"></i> Tutor | Instructor
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tarjetas de Estadísticas (calculadas en Tutor\PerfilController) --}}
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm text-center py-4 h-100">
            <h2 class="fw-bold mb-1" style="color: var(--unilearning-blue);">{{ $estadisticas['cursos'] }}</h2>
            <span class="text-muted">{{ $estadisticas['cursos'] === 1 ? 'Curso creado' : 'Cursos creados' }}</span>
            <small class="text-muted d-block mt-1">
                {{ $estadisticas['publicados'] }} {{ $estadisticas['publicados'] === 1 ? 'publicado' : 'publicados' }}
            </small>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm text-center py-4 h-100">
            <h2 class="fw-bold mb-1" style="color: var(--unilearning-blue);">{{ $estadisticas['estudiantes'] }}</h2>
            <span class="text-muted">{{ $estadisticas['estudiantes'] === 1 ? 'Estudiante activo' : 'Estudiantes activos' }}</span>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm text-center py-4 h-100">
            <h2 class="fw-bold mb-1" style="color: var(--unilearning-blue);">{{ $estadisticas['completitud'] }}%</h2>
            <span class="text-muted">Perfil completado</span>
            @if ($faltantes->isNotEmpty())
                <small class="text-muted d-block mt-1 px-3">Te falta: {{ $faltantes->implode(', ') }}</small>
            @endif
        </div>
    </div>

    {{-- Información Personal --}}
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0" style="color: var(--unilearning-blue);">
                    <i class="bi bi-person-badge me-2"></i> Información personal
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex align-items-center py-3 border-0">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: var(--unilearning-petroleum);">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Nombre completo</small>
                            <strong>{{ auth()->user()->primer_nombre }} {{ auth()->user()->segundo_nombre }} {{ auth()->user()->primer_apellido }} {{ auth()->user()->segundo_apellido }}</strong>
                        </div>
                    </li>
                    <li class="list-group-item d-flex align-items-center py-3 border-0">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: var(--unilearning-petroleum);">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Correo electrónico</small>
                            <strong>{{ auth()->user()->email }}</strong>
                        </div>
                    </li>
                    <li class="list-group-item d-flex align-items-center py-3 border-0">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: var(--unilearning-petroleum);">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Teléfono</small>
                            <strong>{{ auth()->user()->telefono ?? 'No registrado' }}</strong>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Información del Instructor (Desde el Modelo Perfil_Instructor) --}}
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0" style="color: var(--unilearning-blue);">
                    <i class="bi bi-briefcase me-2"></i> Información Profesional
                </h5>
            </div>
            <div class="card-body">
                @if($perfil)
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item py-3 border-0">
                            <small class="text-muted d-block mb-1">Especialidad</small>
                            <strong>{{ $perfil->especialidad ?? 'No definida' }}</strong>
                        </li>
                        <li class="list-group-item py-3 border-0">
                            <small class="text-muted d-block mb-1">Años de experiencia</small>
                            <strong>{{ $perfil->experiencia_anos ?? 0 }} {{ ($perfil->experiencia_anos ?? 0) === 1 ? 'año' : 'años' }}</strong>
                        </li>
                        <li class="list-group-item py-3 border-0">
                            <small class="text-muted d-block mb-1">Biografía</small>
                            <p class="mb-0 text-muted">{{ $perfil->biografia ?? 'Sin biografía registrada aún.' }}</p>
                        </li>
                        <li class="list-group-item d-flex gap-4 py-3 border-0">
                            <div>
                                <small class="text-muted d-block mb-1">Sitio Web</small>
                                @if($perfil->sitio_web)
                                    <a href="{{ $perfil->sitio_web }}" target="_blank" class="text-decoration-none">{{ $perfil->sitio_web }}</a>
                                @else
                                    <span class="text-muted">No registrado</span>
                                @endif
                            </div>
                            <div>
                                <small class="text-muted d-block mb-1">LinkedIn</small>
                                @if($perfil->linkedin)
                                    <a href="{{ $perfil->linkedin }}" target="_blank" class="text-decoration-none">Ver perfil</a>
                                @else
                                    <span class="text-muted">No registrado</span>
                                @endif
                            </div>
                        </li>
                    </ul>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-exclamation-circle fs-1 text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-1">Tu perfil profesional todavía no está registrado.</p>
                        <small class="text-muted">Sin él no puedes crear cursos. Consulta con el administrador de la plataforma.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection