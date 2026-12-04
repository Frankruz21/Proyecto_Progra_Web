
@extends('layouts.admin')

@section('title', 'Cursos | UniLearning')

@section('page-title', 'Gestión de cursos')
@section('page-subtitle', 'Administra la publicación y visibilidad de los cursos de la plataforma')

@section('content')

{{-- MENSAJES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

{{-- TABLA DE CURSOS --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white border-0 py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-1 fw-bold">Todos los cursos</h5>
                <p class="text-muted small mb-0">
                    Consulta y administra los cursos registrados en UniLearning.
                </p>
            </div>

            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                {{ $cursos->total() }} cursos registrados
            </span>
        </div>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Curso</th>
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
                            <td class="ps-4" style="min-width: 220px;">
                                <div>
                                    <span class="fw-semibold d-block">
                                        {{ $curso->titulo }}
                                    </span>

                                    @if($curso->es_destacado)
                                        <span class="text-warning small">
                                            <i class="bi bi-star-fill"></i>
                                            Destacado
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- INSTRUCTOR --}}
                            <td style="min-width: 160px;">
                                {{ $nombreInstructor }}
                            </td>

                            {{-- CATEGORÍA --}}
                            <td>
                                {{ $curso->categoria?->nombre ?? 'Sin categoría' }}
                            </td>

                            {{-- PRECIO --}}
                            <td class="text-nowrap">
                                L. {{ number_format($curso->precio, 2) }}
                            </td>

                            {{-- ESTADO --}}
                            <td>
                                @if($curso->fecha_publicacion)
                                    <span class="badge bg-success-subtle text-success">
                                        Publicado
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        Borrador
                                    </span>
                                @endif
                            </td>

                            {{-- FECHA --}}
                            <td class="text-nowrap">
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
                                        class="btn btn-sm {{ $curso->es_destacado ? 'btn-warning' : 'btn-outline-secondary' }}"
                                        title="{{ $curso->es_destacado ? 'Quitar destacado' : 'Marcar como destacado' }}"
                                    >
                                        <i class="bi {{ $curso->es_destacado ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    </button>
                                </form>
                            </td>

                            {{-- ACCIONES --}}
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">

                                    {{-- VER AULA --}}
                                    <a
                                        href="{{ route('manager.aula', ['curso' => $curso->id]) }}"
                                        class="btn btn-sm btn-outline-primary"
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
                                                class="btn btn-sm btn-outline-secondary"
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
                                                class="btn btn-sm btn-outline-success"
                                                title="Publicar curso"
                                            >
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-journal-x fs-1 text-muted"></i>
                                <h6 class="mt-3 fw-semibold">No hay cursos registrados</h6>
                                <p class="text-muted small mb-0">
                                    Cuando se registren cursos, aparecerán aquí.
                                </p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- PAGINACIÓN --}}
    @if($cursos->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <small class="text-muted">
                    Mostrando {{ $cursos->firstItem() }} a {{ $cursos->lastItem() }}
                    de {{ $cursos->total() }} cursos
                </small>

                {{ $cursos->links() }}

            </div>
        </div>
    @endif

</div>

@endsection
