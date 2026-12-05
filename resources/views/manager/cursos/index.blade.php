
@extends('layouts.admin')

@section('title', 'Cursos | UniLearning')

@section('page-title', 'Gestión de cursos')
@section('page-subtitle', 'Administra la publicación y visibilidad de los cursos de la plataforma')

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
<div class="courses-welcome mb-4">
    <div>
        <span class="courses-welcome-label">
            <i class="bi bi-journal-bookmark-fill me-1"></i>
            Administración académica
        </span>

        <h2>Gestión de cursos</h2>

        <p>
            Supervisa los cursos de UniLearning, controla su publicación
            y destaca aquellos que merecen mayor visibilidad.
        </p>
    </div>

    <div class="courses-welcome-icon">
        <i class="bi bi-collection-play-fill"></i>
    </div>
</div>

{{-- TABLA DE CURSOS --}}
<div class="manager-courses-card">

    {{-- ENCABEZADO DE TABLA --}}
    <div class="manager-courses-header">
        <div>
            <h3>
                <i class="bi bi-journal-text me-2"></i>
                Todos los cursos
            </h3>

            <p>
                Consulta y administra los cursos registrados en UniLearning.
            </p>
        </div>

        <div class="courses-count">
            <i class="bi bi-collection me-2"></i>
            {{ $cursos->total() }} cursos registrados
        </div>
    </div>

    {{-- CONTENIDO --}}
    <div class="table-responsive">
        <table class="table manager-courses-table align-middle mb-0">

            <thead>
                <tr>
                    <th class="ps-4">Curso</th>
                    <th>Instructor</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Publicación</th>
                    <th>Fecha</th>
                    <th class="text-center">Destacado</th>
                    <th class="text-center pe-4">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($cursos as $curso)

                    @php
                        $usuarioInstructor = $curso->instructor?->user;

                        $nombreInstructor = $usuarioInstructor
                            ? trim(
                                $usuarioInstructor->primer_nombre . ' ' .
                                $usuarioInstructor->segundo_nombre . ' ' .
                                $usuarioInstructor->primer_apellido . ' ' .
                                $usuarioInstructor->segundo_apellido
                            )
                            : 'Sin instructor';
                    @endphp

                    <tr>
                        {{-- CURSO --}}
                        <td class="ps-4 course-title-cell">
                            <div class="course-name">
                                {{ $curso->titulo }}
                            </div>

                            @if($curso->es_destacado)
                                <span class="course-featured-label">
                                    <i class="bi bi-star-fill me-1"></i>
                                    Destacado
                                </span>
                            @endif
                        </td>

                        {{-- INSTRUCTOR --}}
                        <td>
                            <div class="course-instructor">
                                <div class="course-instructor-icon">
                                    <i class="bi bi-person"></i>
                                </div>

                                <span>{{ $nombreInstructor }}</span>
                            </div>
                        </td>

                        {{-- CATEGORÍA --}}
                        <td>
                            <span class="course-category">
                                {{ $curso->categoria?->nombre ?? 'Sin categoría' }}
                            </span>
                        </td>

                        {{-- PRECIO --}}
                        <td class="course-price">
                            L. {{ number_format($curso->precio, 2) }}
                        </td>

                        {{-- ESTADO --}}
                        <td>
                            @if($curso->fecha_publicacion)
                                <span class="course-status status-published">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Publicado
                                </span>
                            @else
                                <span class="course-status status-draft">
                                    <i class="bi bi-file-earmark-text"></i>
                                    Borrador
                                </span>
                            @endif
                        </td>

                        {{-- FECHA --}}
                        <td class="course-date">
                            @if($curso->fecha_publicacion)
                                {{ \Carbon\Carbon::parse($curso->fecha_publicacion)->format('d/m/Y') }}
                            @else
                                <span class="text-muted">Sin publicar</span>
                            @endif
                        </td>

                        {{-- DESTACADO --}}
                        <td class="text-center">
                            <form
                                action="{{ route('manager.cursos.destacar', $curso->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="course-action-btn {{ $curso->es_destacado ? 'action-featured-active' : 'action-featured' }}"
                                    title="{{ $curso->es_destacado ? 'Quitar destacado' : 'Marcar como destacado' }}"
                                >
                                    <i class="bi {{ $curso->es_destacado ? 'bi-star-fill' : 'bi-star' }}"></i>
                                </button>
                            </form>
                        </td>

                        {{-- ACCIONES --}}
                        <td class="text-center pe-4">
                            <div class="course-actions">

                                {{-- VER AULA --}}
                                <a
                                    href="{{ route('manager.aula', ['curso' => $curso->id]) }}"
                                    class="course-action-btn action-view"
                                    title="Ver curso"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- PUBLICAR / OCULTAR --}}
                                @if($curso->fecha_publicacion)

                                    <form
                                        action="{{ route('manager.cursos.ocultar', $curso->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Deseas ocultar este curso?');"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="course-action-btn action-hide"
                                            title="Ocultar curso"
                                        >
                                            <i class="bi bi-eye-slash"></i>
                                        </button>
                                    </form>

                                @else

                                    <form
                                        action="{{ route('manager.cursos.publicar', $curso->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Deseas publicar este curso?');"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="course-action-btn action-publish"
                                            title="Publicar curso"
                                        >
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8">
                            <div class="courses-empty-state">
                                <div class="courses-empty-icon">
                                    <i class="bi bi-journal-x"></i>
                                </div>

                                <h5>No hay cursos registrados</h5>

                                <p>
                                    Cuando se registren cursos, aparecerán aquí.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

    {{-- PAGINACIÓN --}}
    @if($cursos->hasPages())
        <div class="manager-courses-footer">
            <small>
                Mostrando {{ $cursos->firstItem() }} a {{ $cursos->lastItem() }}
                de {{ $cursos->total() }} cursos
            </small>

            {{ $cursos->links() }}
        </div>
    @endif

</div>

@endsection

@push('styles')
<style>

/* ENCABEZADO */
.courses-welcome {
    background: linear-gradient(120deg, #143D60, #27667B);
    border-radius: 18px;
    padding: 28px 32px;
    color: white;
    min-height: 175px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    position: relative;
}

.courses-welcome > div:first-child {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.courses-welcome-label {
    display: inline-block;
    background: rgba(221,235,157,.12);
    color: #DDEB9D;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 12px;
}

.courses-welcome h2 {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 8px;
}

.courses-welcome p {
    color: rgba(255,255,255,.75);
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 0;
}

.courses-welcome-icon {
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

.courses-welcome-icon i {
    font-size: 75px;
    color: #DDEB9D;
}

/* ALERTAS */
.manager-alert {
    border: none;
    border-radius: 12px;
    font-size: 13px;
}

/* CONTENEDOR */
.manager-courses-card {
    background: white;
    border: 1px solid #edf0f3;
    border-radius: 15px;
    overflow: hidden;
}

.manager-courses-header {
    padding: 22px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    border-bottom: 1px solid #f0f2f4;
}

.manager-courses-header h3 {
    color: #143D60;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 5px;
}

.manager-courses-header h3 i {
    color: #27667B;
}

.manager-courses-header p {
    color: #84919e;
    font-size: 11px;
    margin-bottom: 0;
}

.courses-count {
    background: #eaf1f8;
    color: #143D60;
    border-radius: 10px;
    padding: 9px 13px;
    font-size: 11px;
    font-weight: 700;
}

/* TABLA */
.manager-courses-table {
    min-width: 1050px;
}

.manager-courses-table thead th {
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

.manager-courses-table tbody td {
    padding: 15px 12px;
    border-bottom: 1px solid #f0f2f4;
    color: #566575;
    font-size: 12px;
    vertical-align: middle;
}

.manager-courses-table tbody tr:last-child td {
    border-bottom: none;
}

.manager-courses-table tbody tr {
    transition: background .2s ease;
}

.manager-courses-table tbody tr:hover {
    background: #fafcfd;
}

/* NOMBRE DEL CURSO */
.course-title-cell {
    min-width: 220px;
}

.course-name {
    color: #143D60;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.5;
}

.course-featured-label {
    display: inline-block;
    color: #b58b26;
    background: #fff7df;
    padding: 4px 7px;
    border-radius: 6px;
    font-size: 9px;
    font-weight: 700;
    margin-top: 5px;
}

/* INSTRUCTOR */
.course-instructor {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 150px;
}

.course-instructor-icon {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: #eaf1f8;
    color: #143D60;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.course-instructor span {
    font-size: 11px;
}

/* CATEGORÍA Y PRECIO */
.course-category {
    display: inline-block;
    background: #e9f4f5;
    color: #27667B;
    padding: 6px 9px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 600;
}

.course-price {
    color: #143D60 !important;
    font-weight: 700;
    white-space: nowrap;
}

/* ESTADOS */
.course-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-published {
    background: #edf6e8;
    color: #649346;
}

.status-draft {
    background: #f0f2f4;
    color: #778391;
}

.course-date {
    white-space: nowrap;
    font-size: 11px !important;
}

/* BOTONES */
.course-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}

.course-action-btn {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    text-decoration: none;
    cursor: pointer;
    transition: all .2s ease;
}

.course-action-btn:hover {
    transform: translateY(-2px);
}

.action-view {
    background: #eaf1f8;
    color: #143D60;
}

.action-view:hover {
    background: #143D60;
    color: white;
}

.action-featured {
    background: #f2f3f5;
    color: #87929d;
}

.action-featured:hover {
    background: #fff1c7;
    color: #b58b26;
}

.action-featured-active {
    background: #fff1c7;
    color: #b58b26;
}

.action-featured-active:hover {
    background: #f8e3a0;
    color: #9c741b;
}

.action-publish {
    background: #edf6e8;
    color: #649346;
}

.action-publish:hover {
    background: #649346;
    color: white;
}

.action-hide {
    background: #f0f2f4;
    color: #778391;
}

.action-hide:hover {
    background: #778391;
    color: white;
}

/* ESTADO VACÍO */
.courses-empty-state {
    text-align: center;
    padding: 55px 20px;
}

.courses-empty-icon {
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

.courses-empty-state h5 {
    color: #143D60;
    font-size: 14px;
    font-weight: 700;
}

.courses-empty-state p {
    color: #8995a1;
    font-size: 12px;
    margin-bottom: 0;
}

/* PAGINACIÓN */
.manager-courses-footer {
    padding: 17px 24px;
    border-top: 1px solid #f0f2f4;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.manager-courses-footer small {
    color: #84919e;
    font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .courses-welcome {
        padding: 23px;
    }

    .courses-welcome h2 {
        font-size: 21px;
    }

    .courses-welcome-icon {
        display: none;
    }

    .manager-courses-header {
        padding: 18px;
    }

    .manager-courses-footer {
        padding: 15px 18px;
    }
}

</style>
@endpush
