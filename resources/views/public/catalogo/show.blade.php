@extends('layouts.public')

@section('title', ($curso->titulo ?? 'Detalle del Curso') . ' | UniLearning')

@section('content')

<style>
    .course-detail-page {
        background: #F5F7FA;
        padding-bottom: 60px;
    }

    .detail-hero {
        background: linear-gradient(135deg, #143D60, #27667B);
        color: white;
        padding: 55px 20px;
    }

    .detail-container {
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
    }

    .detail-breadcrumb {
        color: rgba(255,255,255,.7);
        font-size: .9rem;
        margin-bottom: 25px;
    }

    .detail-breadcrumb a {
        color: #DDEB9D;
        text-decoration: none;
    }

    .detail-breadcrumb a:hover {
        text-decoration: underline;
    }

    .detail-category {
        color: #DDEB9D;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 800;
        font-size: .8rem;
        margin-bottom: 12px;
    }

    .detail-title {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .detail-description-short {
        max-width: 700px;
        color: rgba(255,255,255,.85);
        font-size: 1.1rem;
        line-height: 1.7;
    }

    .detail-info-row {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
        margin-top: 25px;
        color: rgba(255,255,255,.9);
    }

    .detail-info-row span {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-info-row i {
        color: #DDEB9D;
    }

    .detail-main {
        max-width: 1200px;
        margin: -30px auto 0;
        padding: 0 20px;
        position: relative;
        z-index: 2;
    }

    .detail-content-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 35px rgba(20,61,96,.08);
    }

    .detail-section {
        margin-bottom: 35px;
    }

    .detail-section:last-child {
        margin-bottom: 0;
    }

    .detail-section-title {
        color: #143D60;
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-section-title i {
        color: #27667B;
    }

    .detail-text {
        color: #667085;
        line-height: 1.8;
        font-size: .97rem;
    }

    .detail-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .detail-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #667085;
        margin-bottom: 13px;
        line-height: 1.6;
    }

    .detail-list li i {
        color: #A0C878;
        font-size: 1.1rem;
        margin-top: 3px;
    }

    .detail-sidebar {
        position: sticky;
        top: 100px;
    }

    .detail-purchase-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(20,61,96,.08);
        border: 1px solid #E8EDF2;
    }

    .detail-course-cover {
        height: 240px;
        background: linear-gradient(135deg, #143D60, #27667B);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .detail-course-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-course-cover i.cover-icon {
        font-size: 5rem;
        color: rgba(255,255,255,.9);
    }

    .detail-cover-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #DDEB9D;
        color: #143D60;
        border-radius: 50px;
        padding: 7px 12px;
        font-size: .75rem;
        font-weight: 800;
    }

    .detail-purchase-body {
        padding: 25px;
    }

    .detail-price {
        color: #143D60;
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 5px;
    }

    .detail-price-note {
        color: #667085;
        font-size: .85rem;
        margin-bottom: 20px;
    }

    .detail-enroll-btn {
        width: 100%;
        display: block;
        background: #143D60;
        color: white;
        border: none;
        text-decoration: none;
        text-align: center;
        border-radius: 12px;
        padding: 15px;
        font-weight: 800;
        font-size: 1rem;
        transition: .2s;
        margin-bottom: 12px;
    }

    .detail-enroll-btn:hover {
        background: #27667B;
        color: white;
        transform: translateY(-2px);
    }

    .detail-cart-btn {
        width: 100%;
        display: block;
        background: white;
        color: #143D60;
        border: 2px solid #143D60;
        text-decoration: none;
        text-align: center;
        border-radius: 12px;
        padding: 13px;
        font-weight: 800;
        transition: .2s;
    }

    .detail-cart-btn:hover {
        background: #F5F7FA;
        color: #27667B;
    }

    .detail-btn-reset {
        font-family: inherit;
        font-size: 1rem;
        line-height: normal;
        cursor: pointer;
    }

    .detail-owned { margin-bottom: 14px; }

    .detail-owned p { color: #64748b; margin-top: 10px; }

    .detail-owned-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: .85rem;
        font-weight: 800;
        background: #E5F1F3;
        color: #27667B;
    }

    .detail-owned-badge--activo { background: #E6F2D8; color: #3E6B1F; }
    .detail-owned-badge--finalizado { background: #DDEB9D; color: #143D60; }
    .detail-owned-badge--carrito { background: #E5F1F3; color: #27667B; }

    .detail-includes {
        margin-top: 25px;
    }

    .detail-includes h4 {
        color: #143D60;
        font-weight: 800;
        font-size: 1rem;
        margin-bottom: 15px;
    }

    .detail-includes ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .detail-includes li {
        color: #667085;
        font-size: .9rem;
        margin-bottom: 12px;
        display: flex;
        gap: 10px;
    }

    .detail-includes li i {
        color: #27667B;
    }

    .detail-instructor-card {
        background: #F5F7FA;
        border: 1px solid #E8EDF2;
        border-radius: 16px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .detail-instructor-avatar {
        width: 70px;
        height: 70px;
        min-width: 70px;
        border-radius: 50%;
        background: #DDEB9D;
        color: #143D60;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 900;
        overflow: hidden;
    }

    .detail-instructor-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-instructor-info h4 {
        color: #143D60;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .detail-instructor-info p {
        color: #667085;
        margin: 0;
        font-size: .9rem;
    }

    .detail-module {
        border: 1px solid #E8EDF2;
        border-radius: 13px;
        margin-bottom: 12px;
        overflow: hidden;
    }

    .detail-module-header {
        background: #F5F7FA;
        padding: 17px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .detail-module-header h4 {
        color: #143D60;
        font-size: 1rem;
        font-weight: 800;
        margin: 0;
    }

    .detail-module-header span {
        color: #667085;
        font-size: .8rem;
        white-space: nowrap;
    }

    .detail-module-lessons {
        padding: 15px 20px;
    }

    .detail-lesson {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        color: #667085;
        border-bottom: 1px solid #F0F2F5;
        font-size: .9rem;
    }

    .detail-lesson:last-child {
        border-bottom: none;
    }

    .detail-lesson i {
        color: #27667B;
    }

    .detail-lesson-exam-badge {
        background: #EEF6E3;
        color: #143D60;
        font-size: .75rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .detail-lesson-duration {
        margin-left: auto;
        font-size: .8rem;
        white-space: nowrap;
    }

    .detail-requirements-box {
        background: #F5F7FA;
        border-radius: 15px;
        padding: 22px;
    }

    .detail-requirements-box .detail-list li:last-child {
        margin-bottom: 0;
    }

    .detail-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #27667B;
        text-decoration: none;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .detail-back-link:hover {
        color: #143D60;
    }

    .detail-testimonial-card {
        background: #F5F7FA;
        border: 1px solid #E8EDF2;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 12px;
    }

    @media (max-width: 991px) {
        .detail-sidebar {
            position: static;
            margin-top: 30px;
        }
    }

    @media (max-width: 768px) {
        .detail-hero {
            padding: 40px 20px 65px;
        }

        .detail-content-card {
            padding: 22px;
        }

        .detail-info-row {
            gap: 15px;
        }

        .detail-module-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-instructor-card {
            align-items: flex-start;
        }
    }
</style>

@php
    $instructorPerfil = $curso->instructor;
    $instructorUser = $instructorPerfil?->user;
    $nombreInstructor = $instructorUser?->nombre_completo ?: 'Instructor UniLearning';
    $inicialesInstructor = collect(explode(' ', $nombreInstructor))
        ->filter()
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->take(2)
        ->implode('');

    // Convertir objetivos y requisitos (si vienen como texto separado por saltos de línea o JSON/array)
    $listaObjetivos = is_array($curso->objetivos)
        ? $curso->objetivos
        : array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $curso->objetivos)));

    $listaRequisitos = is_array($curso->requisitos)
        ? $curso->requisitos
        : array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $curso->requisitos)));

    $testimonios = $curso->testimonios_aprobados ?? collect();
    $rutaAprendizaje = $curso->rutaAprendizaje ?? $curso->ruta_aprendizaje ?? null;
@endphp

<div class="course-detail-page">

    {{-- HERO --}}
    <section class="detail-hero">
        <div class="detail-container">

            <div class="detail-breadcrumb">
                <a href="{{ route('public.home') }}">Inicio</a>
                <span class="mx-2">/</span>
                <a href="{{ route('catalogo.index') }}">Catálogo</a>
                <span class="mx-2">/</span>
                <span>{{ $curso->titulo }}</span>
            </div>

            <div class="detail-category">
                {{ $curso->categoria->nombre ?? 'Curso' }}
                @if ($rutaAprendizaje)
                    · Ruta: {{ $rutaAprendizaje->nombre }}
                @endif
            </div>

            <h1 class="detail-title">
                {{ $curso->titulo }}
            </h1>

            @if ($curso->descripcion_corta)
                <p class="detail-description-short">
                    {{ $curso->descripcion_corta }}
                </p>
            @endif

            <div class="detail-info-row">
                @if ($curso->nivel)
                    <span>
                        <i class="bi bi-bar-chart-fill"></i>
                        {{ $curso->nivel->nombre }}
                    </span>
                @endif

                @if ($curso->duracion_horas)
                    <span>
                        <i class="bi bi-clock-fill"></i>
                        {{ $curso->duracion_horas }} horas
                    </span>
                @endif

                <span>
                    <i class="bi bi-play-circle-fill"></i>
                    Curso online
                </span>

                <span>
                    <i class="bi bi-patch-check-fill"></i>
                    Certificado
                </span>
            </div>

        </div>
    </section>

    {{-- CONTENIDO --}}
    <div class="detail-main">
        <div class="row g-4">

            {{-- COLUMNA PRINCIPAL --}}
            <div class="col-lg-8">

                <div class="detail-content-card">

                    {{-- RUTA DE APRENDIZAJE--}}
                    @if ($rutaAprendizaje)
                        <section class="detail-section">
                            <h2 class="detail-section-title">
                                <i class="bi bi-signpost-split"></i>
                                Ruta de aprendizaje
                            </h2>
                            <div class="detail-requirements-box">
                                <strong class="d-block text-[#143D60] mb-1">{{ $rutaAprendizaje->nombre }}</strong>
                                @if ($rutaAprendizaje->descripcion)
                                    <p class="detail-text mb-0">{{ $rutaAprendizaje->descripcion }}</p>
                                @endif
                            </div>
                        </section>
                    @endif

                    {{-- DESCRIPCIÓN --}}
                    @if ($curso->descripcion)
                        <section class="detail-section">
                            <h2 class="detail-section-title">
                                <i class="bi bi-book"></i>
                                Sobre este curso
                            </h2>

                            <div class="detail-text">
                                {!! nl2br(e($curso->descripcion)) !!}
                            </div>
                        </section>
                    @endif

                    {{-- OBJETIVOS --}}
                    @if (count($listaObjetivos) > 0)
                        <section class="detail-section">
                            <h2 class="detail-section-title">
                                <i class="bi bi-bullseye"></i>
                                ¿Qué aprenderás?
                            </h2>

                            <ul class="detail-list">
                                @foreach ($listaObjetivos as $objetivo)
                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>{{ $objetivo }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- INSTRUCTOR --}}
                    @if ($instructorPerfil)
                        <section class="detail-section">
                            <h2 class="detail-section-title">
                                <i class="bi bi-person-video3"></i>
                                Instructor
                            </h2>

                            <div class="detail-instructor-card">
                                <div class="detail-instructor-avatar">
                                    @if ($instructorUser?->fotografia)
                                        <img src="{{ asset('storage/' . $instructorUser->fotografia) }}" alt="{{ $nombreInstructor }}">
                                    @else
                                        {{ $inicialesInstructor ?: 'IN' }}
                                    @endif
                                </div>

                                <div class="detail-instructor-info">
                                    <h4>{{ $nombreInstructor }}</h4>
                                    <p>{{ $instructorPerfil->especialidad ?? 'Instructor especialista' }}</p>
                                </div>
                            </div>
                        </section>
                    @endif

                    {{-- CONTENIDO DEL CURSO - MÓDULOS, LECCIONES Y NOMBRE DE EXÁMENES --}}
                    <section class="detail-section">
                        <h2 class="detail-section-title">
                            <i class="bi bi-list-check"></i>
                            Contenido del curso
                        </h2>

                        <p class="detail-text mb-4">
                            Conoce los módulos, lecciones y evaluaciones que forman parte de este curso
                            ({{ $modulosMeta['total_modulos'] ?? $curso->modulos->count() }} módulos en total).
                        </p>

                        @forelse ($curso->modulos as $modulo)
                            @php
                                $totalMinutos = $modulo->lecciones->sum('duracion_min');
                                $horasModulo = round($totalMinutos / 60, 1);
                            @endphp

                            <div class="detail-module">
                                <div class="detail-module-header">
                                    <h4>{{ $modulo->titulo }}</h4>
                                    <span>
                                        {{ $modulo->lecciones->count() }} {{ $modulo->lecciones->count() === 1 ? 'lección' : 'lecciones' }}
                                        @if ($totalMinutos > 0)
                                            · {{ $totalMinutos >= 60 ? $horasModulo . ' h' : $totalMinutos . ' min' }}
                                        @endif
                                    </span>
                                </div>

                                <div class="detail-module-lessons">
                                    @forelse ($modulo->lecciones as $leccion)
                                        <div class="detail-lesson">
                                            <i class="bi {{ $leccion->tipo === 'video' ? 'bi-play-circle' : 'bi-file-earmark-text' }}"></i>
                                            <span>{{ $leccion->titulo }}</span>

                                            @if ($leccion->examen)
                                                <span class="detail-lesson-exam-badge">
                                                    <i class="bi bi-ui-checks"></i>
                                                    Examen: {{ $leccion->examen->nombre ?? $leccion->examen->titulo ?? 'Evaluación' }}
                                                </span>
                                            @endif

                                            @if ($leccion->duracion_min)
                                                <span class="detail-lesson-duration">{{ $leccion->duracion_min }} min</span>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="detail-lesson text-muted">
                                            <span>Sin lecciones registradas en este módulo.</span>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @empty
                            <p class="detail-text">Este curso aún no tiene módulos publicados.</p>
                        @endforelse

                        @if (($modulosMeta['last_page'] ?? 1) > 1)
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                @if (($modulosMeta['current_page'] ?? 1) > 1)
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $modulosMeta['current_page'] - 1]) }}" class="btn btn-sm btn-outline-secondary">
                                        &laquo; Módulos anteriores
                                    </a>
                                @else
                                    <span></span>
                                @endif

                                <span class="text-muted small">
                                    Página {{ $modulosMeta['current_page'] }} de {{ $modulosMeta['last_page'] }}
                                </span>

                                @if (($modulosMeta['current_page'] ?? 1) < ($modulosMeta['last_page'] ?? 1))
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $modulosMeta['current_page'] + 1]) }}" class="btn btn-sm btn-outline-secondary">
                                        Siguientes módulos &raquo;
                                    </a>
                                @endif
                            </div>
                        @endif
                    </section>

                    {{-- REQUISITOS --}}
                    @if (count($listaRequisitos) > 0)
                        <section class="detail-section">
                            <h2 class="detail-section-title">
                                <i class="bi bi-clipboard-check"></i>
                                Requisitos
                            </h2>

                            <div class="detail-requirements-box">
                                <ul class="detail-list">
                                    @foreach ($listaRequisitos as $requisito)
                                        <li>
                                            <i class="bi bi-check-circle-fill"></i>
                                            <span>{{ $requisito }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </section>
                    @endif

                    {{-- TESTIMONIOS --}}
                    <section class="detail-section">
                        <h2 class="detail-section-title">
                            <i class="bi bi-chat-quote"></i>
                            Testimonios de estudiantes
                        </h2>

                        @forelse ($testimonios as $testimonio)
                            <div class="detail-testimonial-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong style="color: #143D60;">
                                        {{ $testimonio->user?->nombre_completo ?: 'Estudiante' }}
                                    </strong>
                                    <span style="color: #EAB308;">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= ($testimonio->calificacion ?? 5) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </span>
                                </div>
                                <p class="detail-text mb-0">{{ $testimonio->texto }}</p>
                            </div>
                        @empty
                            <p class="detail-text mb-0">Aún no hay testimonios aprobados para este curso.</p>
                        @endforelse
                    </section>

                </div>

            </div>

            {{-- COMPRAR EL CURSO  --}}
            <div class="col-lg-4">

                <div class="detail-sidebar">

                    <div class="detail-purchase-card">

                        <div class="detail-course-cover">
                            @if ($curso->portada)
                                <img src="{{ asset('storage/' . $curso->portada) }}" alt="{{ $curso->titulo }}">
                            @else
                                <i class="bi bi-code-slash cover-icon"></i>
                            @endif

                            @if ($curso->es_destacado)
                                <span class="detail-cover-badge">
                                    <i class="bi bi-star-fill me-1"></i>
                                    Curso destacado
                                </span>
                            @endif
                        </div>

                        <div class="detail-purchase-body">

                            <div class="detail-price">
                                {{ (float) $curso->precio > 0 ? 'L ' . number_format((float) $curso->precio, 2) : 'Gratis' }}
                            </div>

                            <div class="detail-price-note">
                                {{ (float) $curso->precio > 0 ? 'Pago único · Acceso al curso' : 'Acceso gratuito al curso' }}
                            </div>

                            {{-- Mensajes de la acción anterior (agregar al carrito, curso ya adquirido, etc.) --}}
                            @foreach (['success' => 'success', 'info' => 'secondary', 'error' => 'danger'] as $clave => $tipo)
                                @if (session($clave))
                                    <div class="alert alert-{{ $tipo }} py-2 px-3 small" role="alert">
                                        {{ session($clave) }}
                                    </div>
                                @endif
                            @endforeach

                            @if ($estadoMatricula)
                                {{-- El usuario ya tiene el curso (activo o finalizado): no se puede volver a comprar --}}
                                <div class="detail-owned">
                                    <span class="detail-owned-badge detail-owned-badge--{{ $estadoMatricula }}">
                                        <i class="bi {{ $estadoMatricula === 'finalizado' ? 'bi-patch-check-fill' : 'bi-check-circle-fill' }} me-1"></i>
                                        {{ $estadoMatricula === 'finalizado' ? 'Curso completado' : 'Ya estás matriculado' }}
                                    </span>
                                    <p class="small mb-3">
                                        {{ $estadoMatricula === 'finalizado'
                                            ? 'Ya completaste este curso. Puedes volver a revisarlo cuando quieras.'
                                            : 'Este curso ya está en tu cuenta. Continúa donde lo dejaste.' }}
                                    </p>
                                </div>

                                <a href="{{ route('student.cursos') }}" class="detail-enroll-btn">
                                    <i class="bi bi-journal-bookmark me-2"></i>
                                    Ir a mis cursos
                                </a>
                            @elseif ($enCarrito)
                                <div class="detail-owned">
                                    <span class="detail-owned-badge detail-owned-badge--carrito">
                                        <i class="bi bi-cart-check-fill me-1"></i>
                                        Está en tu carrito
                                    </span>
                                </div>

                                <a href="{{ route('carrito.index') }}" class="detail-enroll-btn">
                                    <i class="bi bi-cart-check me-2"></i>
                                    Ir al carrito
                                </a>
                            @else
                                {{-- Si el visitante no ha iniciado sesión, el middleware auth lo manda al login y vuelve aquí --}}
                                <form method="POST" action="{{ route('carrito.agregar', $curso->id) }}">
                                    @csrf
                                    <input type="hidden" name="comprar_ahora" value="1">
                                    <button type="submit" class="detail-enroll-btn detail-btn-reset">
                                        <i class="bi bi-cart-check me-2"></i>
                                        Inscribirme ahora
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('carrito.agregar', $curso->id) }}">
                                    @csrf
                                    <button type="submit" class="detail-cart-btn detail-btn-reset">
                                        <i class="bi bi-cart-plus me-2"></i>
                                        Agregar al carrito
                                    </button>
                                </form>
                            @endif

                            <div class="detail-includes">
                                <h4>Este curso incluye:</h4>

                                <ul>
                                    <li>
                                        <i class="bi bi-play-circle"></i>
                                        <span>Contenido en línea</span>
                                    </li>

                                    @if ($curso->duracion_horas)
                                        <li>
                                            <i class="bi bi-clock"></i>
                                            <span>{{ $curso->duracion_horas }} horas de contenido</span>
                                        </li>
                                    @endif

                                    <li>
                                        <i class="bi bi-infinity"></i>
                                        <span>Acceso al contenido</span>
                                    </li>

                                    <li>
                                        <i class="bi bi-file-earmark-arrow-down"></i>
                                        <span>Recursos descargables</span>
                                    </li>

                                    <li>
                                        <i class="bi bi-patch-check"></i>
                                        <span>Certificado de finalización</span>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- VOLVER --}}
        <div class="mt-4">
            <a href="{{ route('catalogo.index') }}" class="detail-back-link">
                <i class="bi bi-arrow-left"></i>
                Volver al catálogo
            </a>
        </div>

    </div>

</div>

@endsection