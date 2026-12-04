
@extends('layouts.admin')

@section('title', 'Aula | UniLearning')
@section('page-title', 'Vista previa del curso')

@section('content')

@php
    $modulosActivos = $curso->modulos->filter(fn ($m) => (bool) $m->activo);
    $totalLecciones = $modulosActivos->flatMap->lecciones->count();

    $leccionActualId = $leccionActual?->id;
    $moduloActual = $leccionActual
        ? $modulosActivos->first(fn ($m) => $m->lecciones->contains('id', $leccionActual->id))
        : $modulosActivos->first();

    $leccionesAMostrar = $moduloActual
        ? $moduloActual->lecciones
        : collect();
@endphp

<div class="min-h-screen bg-white text-slate-700 p-4 md:p-6 rounded-3xl border border-slate-200 space-y-5" style="font-family: 'Poppins', sans-serif;">

    {{-- REPRODUCTOR --}}
    <x-atomics.video-player
        :tituloCurso="$curso->titulo ?? 'Curso'"
        :descripcion="$curso->descripcion_corta"
        :categoria="$curso->categoria->nombre ?? 'Curso'"
        :titulo="$leccionActual?->titulo ?? 'Selecciona una lección'"
        :imagenFondo="$curso->portada ? asset('storage/' . $curso->portada) : null"
        :urlVideo="$leccionActual?->url_contenido"
        :curso="$curso"
        :instructor="$curso->instructor?->name ?? 'Tú'"
    />

    {{-- FILTRO DE MÓDULOS Y KPIs --}}
    <section class="grid grid-cols-1 md:grid-cols-12 gap-3 items-stretch">

        {{-- Selector de módulos --}}
        <div class="md:col-span-6 lg:col-span-5">
            <label for="selectModulo" class="block text-xs font-semibold text-[#173e63] mb-1 pl-1">
                Módulo
            </label>

            <select
                id="selectModulo"
                onchange="if (this.value) window.location.href = this.value"
                class="w-full h-[52px] rounded-2xl bg-white border border-slate-300 text-[#0f2b3c] text-sm font-medium px-4 shadow-sm focus:outline-none focus:border-[#173e63] focus:ring-2 focus:ring-[#a3d977]"
            >
                @foreach($modulosActivos as $modulo)
                    @php
                        $primera = $modulo->lecciones->first();
                    @endphp

                    <option
                        class="text-slate-800"
                        value="{{ $primera ? route('manager.aula', ['curso' => $curso->id, 'leccion' => $primera->id]) : '' }}"
                        @selected($moduloActual && $moduloActual->id === $modulo->id)
                        @disabled(! $primera)
                    >
                        {{ $modulo->titulo }}{{ $primera ? '' : ' (sin lecciones)' }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- KPIs --}}
        <div class="md:col-span-6 lg:col-span-7 grid grid-cols-2 gap-3 md:self-end">

            <div class="flex items-center justify-between bg-[#eaf1f8] border border-[#d5e2ef] rounded-2xl px-4 h-[52px]">
                <span class="text-xs font-medium text-slate-600">Módulos</span>
                <span class="text-xl font-bold text-[#0f2b3c]">
                    {{ $modulosActivos->count() }}
                </span>
            </div>

            <div class="flex items-center justify-between bg-[#eef6e3] border border-[#d9ebbf] rounded-2xl px-4 h-[52px]">
                <span class="text-xs font-medium text-slate-600">Lecciones</span>
                <span class="text-xl font-bold text-[#0f2b3c]">
                    {{ $totalLecciones }}
                </span>
            </div>

        </div>
    </section>

    {{-- LECCIONES --}}
    <section class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="flex justify-between items-center px-5 py-3 border-b border-slate-200">
            <h2 class="text-[#0f2b3c] font-bold text-base flex items-center gap-2">
                <i class="bi bi-collection-play text-[#173e63]"></i>
                {{ $moduloActual->titulo ?? 'Lecciones' }}
            </h2>

            <span class="text-xs font-medium text-slate-500">
                {{ $leccionesAMostrar->count() }} lecciones
            </span>
        </div>

        {{-- Encabezado --}}
        <div class="grid grid-cols-[1fr_90px_44px] gap-3 px-5 py-2 text-xs font-semibold text-slate-500 bg-[#f5f7fb] border-b border-slate-200">
            <span>Lección</span>
            <span class="text-right">Duración</span>
            <span></span>
        </div>

        <div class="overflow-y-auto max-h-[350px] custom-scrollbar">

            @forelse($leccionesAMostrar as $leccion)

                @php
                    $esActual = $leccionActualId === $leccion->id;
                @endphp

                <a
                    href="{{ route('manager.aula', ['curso' => $curso->id, 'leccion' => $leccion->id]) }}"
                    class="grid grid-cols-[1fr_90px_44px] gap-3 items-center px-5 py-3 border-b border-slate-100 border-l-4 transition hover:bg-[#f5f7fb]
                    {{ $esActual ? 'bg-[#eef6e3] border-l-[#a3d977]' : 'border-l-transparent' }}"
                >
                    <span class="text-sm truncate {{ $esActual ? 'font-bold text-[#0f2b3c]' : 'font-medium text-slate-700' }}">
                        {{ $leccion->titulo }}
                    </span>

                    <span class="text-xs text-slate-500 text-right">
                        {{ $leccion->duracion_min ?? 0 }} min
                    </span>

                    <span class="w-9 h-9 rounded-xl flex items-center justify-center {{ $esActual ? 'bg-[#a3d977] text-[#0f2b3c]' : 'bg-[#173e63] text-white' }}">
                        <i class="bi {{ $esActual ? 'bi-play-fill' : 'bi-play' }}"></i>
                    </span>
                </a>

            @empty

                <p class="px-5 py-8 text-center text-sm text-slate-500">
                    Este módulo aún no tiene lecciones.
                </p>

            @endforelse

        </div>
    </section>

    {{-- TESTIMONIOS --}}
    <section>
        <div class="mt-5">

            <h4 class="fw-bold mb-3" style="color:#0f3d5e;">
                Testimonios
            </h4>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

                @forelse($testimonios as $testimonio)

                    @php
                        $autor = $testimonio->user;

                        $nombreAutor = $autor?->nombre_completo
                            ?: trim(($autor->primer_nombre ?? '') . ' ' . ($autor->primer_apellido ?? ''))
                            ?: 'Estudiante';
                    @endphp

                    <x-testimonio-card
                        :nombre="$nombreAutor"
                        :correo="$autor->email ?? null"
                        :fecha="$testimonio->created_at"
                        :texto="$testimonio->texto ?? ''"
                        :foto="$autor->fotografia ?? null"
                        :calificacion="$testimonio->calificacion"
                        :aprobado="(bool) $testimonio->aprobado"
                    />

                @empty

                    <p class="text-muted small mb-0">
                        No hay testimonios registrados en este curso.
                    </p>

                @endforelse

            </div>
        </div>
    </section>

</div>
@endsection

@push('styles')
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #eef2f7;
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #94a3b8;
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background-color: #173e63;
    }
</style>
@endpush
