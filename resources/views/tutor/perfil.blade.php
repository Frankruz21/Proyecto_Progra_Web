@extends('layouts.tutor')
@section('page-hero') @endsection

@section('title', 'Mi Perfil - Tutor')
@section('page-title', 'Mi perfil')
@section('active-perfil-instructor', 'active')

@section('content')
@php
    $usuario = auth()->user();
    $perfil = $perfil ?? null;
    $estadisticas = $estadisticas ?? [
        'cursos' => 0,
        'publicados' => 0,
        'estudiantes' => 0,
        'completitud' => 0,
    ];
    $faltantes = collect($faltantes ?? []);
@endphp

<div class="row">
    {{-- Banner de Bienvenida --}}
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, var(--unilearning-blue, #143D60), var(--unilearning-petroleum, #27667B)); color: #ffffff;">
            <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-4">
                    {{-- Avatar Grande --}}
                    @if($usuario?->fotografia)
                        <img src="{{ asset('storage/' . $usuario->fotografia) }}"
                             alt="Avatar" class="rounded-circle border border-3 border-white shadow"
                             style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="rounded-circle border border-3 border-white shadow d-flex align-items-center justify-content-center text-white"
                             style="width: 100px; height: 100px; background-color: var(--unilearning-green, #65a35a); font-size: 2.5rem; font-weight: bold;">
                            {{ strtoupper(substr($usuario?->primer_nombre ?? 'T', 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <h3 class="mb-1 fw-bold text-white">
                            ¡Hola, {{ $usuario?->primer_nombre }} {{ $usuario?->primer_apellido }}!
                        </h3>
                        <p class="mb-2 text-white-50">Este es tu espacio personal dentro de UniLearning.</p>
                        <span class="badge rounded-pill" style="background-color: var(--unilearning-light-green, #e9f7ed); color: var(--unilearning-blue, #143D60);">
                            <i class="bi bi-mortarboard-fill me-1"></i> Tutor | Instructor
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Información Personal --}}
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0" style="color: var(--unilearning-blue, #143D60);">
                    <i class="bi bi-person-badge me-2"></i> Información personal
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex align-items-center py-3 border-0">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: var(--unilearning-petroleum, #27667B);">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Nombre completo</small>
                            <strong>
                                {{ collect([
                                    $usuario?->primer_nombre,
                                    $usuario?->segundo_nombre,
                                    $usuario?->primer_apellido,
                                    $usuario?->segundo_apellido,
                                ])->filter()->implode(' ') }}
                            </strong>
                        </div>
                    </li>
                    <li class="list-group-item d-flex align-items-center py-3 border-0">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: var(--unilearning-petroleum, #27667B);">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Correo electrónico</small>
                            <strong>{{ $usuario?->email }}</strong>
                        </div>
                    </li>
                    <li class="list-group-item d-flex align-items-center py-3 border-0">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: var(--unilearning-petroleum, #27667B);">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Teléfono</small>
                            <strong>{{ $usuario?->telefono ?? 'No registrado' }}</strong>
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
                                    <a href="{{ $perfil->sitio_web }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">{{ $perfil->sitio_web }}</a>
                                @else
                                    <span class="text-muted">No registrado</span>
                                @endif
                            </div>
                            <div>
                                <small class="text-muted d-block mb-1">LinkedIn</small>
                                @if($perfil->linkedin)
                                    <a href="{{ $perfil->linkedin }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">Ver perfil</a>
                                @else
                                    <span class="text-muted">No registrado</span>
                                @endif
                            </div>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

Como esta vista conserva "Años de experiencia" y "Sitio Web", y esas columnas no existen en tu tabla, seguirán mostrando 0 años y No registrado. Si quieres, las quito.