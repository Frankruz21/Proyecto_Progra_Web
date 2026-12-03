@extends('layouts.tutor')

@section('title', 'Mis Cursos')
@section('page-title', 'Cursos')

@section('content')

<x-tarjetas
    titulo="Mis Cursos"
    descripcion="Crea, organiza y administra tus cursos, revisa su estructura y acompaña a tus estudiantes."
    :items="[
        ['icono' => 'bi-journal-plus', 'imagen' => null, 'texto' => 'Crear', 'destacado' => false],
        ['icono' => 'bi-book-half', 'imagen' => null, 'texto' => 'Cursos', 'destacado' => true],
        ['icono' => 'bi-people-fill', 'imagen' => null, 'texto' => 'Alumnos', 'destacado' => false],
    ]"
/>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <x-atomics.expand-button
            texto="Nuevo Curso"
            data-bs-toggle="modal"
            data-bs-target="#modalCrearCurso"
        />
    </div>

    {{-- KPIs --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <x-atomics.kpi-card
                titulo="TOTAL CURSOS"
                :valor="$stats['total']"
                colorFondo="#143D60"
                textoInferior="Cursos creados en la plataforma"
            />
        </div>
        <div class="col-md-4">
            <x-atomics.kpi-card
                titulo="PUBLICADOS"
                :valor="$stats['publicados']"
                colorFondo="#27667B"
                textoInferior="Cursos visibles a los estudiantes"
            />
        </div>
        <div class="col-md-4">
            <x-atomics.kpi-card
                titulo="DESTACADOS"
                :valor="$stats['destacados']"
                colorFondo="#A0C878"
                textoInferior="Cursos en la sección principal"
            />
        </div>
    </div>

    {{-- tarjetas --}}
    <div class="row g-4">
        @forelse($cursos as $curso)
            <div class="col-lg-4 col-md-6">
                <x-course-card
                    titulo="{{ $curso->titulo }}"
                    descripcion="{{ $curso->descripcion_corta }}"
                    categoria="{{ $curso->categoria->nombre ?? 'General' }}"
                    :cursoId="$curso->id"
                    :curso="$curso"
                    :imagen="$curso->portada ? asset('storage/' . $curso->portada) : null"
                    :duracionHoras="$curso->duracion_horas"
                    textoBoton="Gestionar"
                    :puedePublicar="is_null($curso->fecha_publicacion)"
                    :rutaPublicar="route('admin.cursos.publicar', $curso->id)"
                    :mostrarCategoria="false"
                    :mostrarEstado="false"
                    :mostrarProgreso="false"
                />
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Aún no tienes cursos creados</h4>
                <p class="text-muted">Haz clic en "Nuevo Curso" para empezar a enseñar.</p>
            </div>
        @endforelse
    </div>

    {{-- paginacion --}}
    @if ($cursos->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $cursos->links() }}
        </div>
    @endif
</div>

{{-- modal --}}
<x-modales.create-curso-modal />

@endsection