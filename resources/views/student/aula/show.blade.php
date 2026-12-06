@extends('layouts.aula')

@section('title', ($actual->titulo ?? $curso->titulo) . ' - Aula Virtual')

@section('content')
@php
    $modulosActivos   = $modulos->filter(fn ($m) => (bool) $m->activo);
    $totalLecciones   = $modulosActivos->flatMap->lecciones->count();
    $completadasArr   = $completadas ?? [];
    $hechas           = count(array_intersect($modulosActivos->flatMap->lecciones->pluck('id')->all(), $completadasArr));
    $leccionActual    = $actual ?? null;
    $moduloActual     = $moduloActual ?? ($leccionActual ? $leccionActual->modulo : $modulosActivos->first());
    $testimoniosCurso = $testimonios ?? collect();
    $usuarioActual    = auth()->user();
    $nombreUsuario    = $usuarioActual?->nombre_completo
        ?: trim(($usuarioActual->primer_nombre ?? '') . ' ' . ($usuarioActual->primer_apellido ?? ''))
        ?: 'Estudiante';
@endphp

{{-- Paleta: azul #173e63 / #0f2b3c, lima #a3d977, fondo blanco y gris #f5f7fb --}}
<div class="min-h-screen bg-white text-slate-700 p-4 md:p-6 rounded-3xl border border-slate-200 space-y-5" style="font-family: 'Poppins', sans-serif;">

    {{--video --}}
    <x-atomics.video-player
        :tituloCurso="$curso->titulo ?? 'Curso'"
        :descripcion="$curso->descripcion_corta"
        :categoria="$curso->categoria->nombre ?? 'Curso'"
        :titulo="$leccionActual->titulo ?? 'Selecciona una lección'"
        :imagenFondo="$curso->portada ? asset('storage/' . $curso->portada) : null"
        :urlVideo="$embed ?? ($enlace ?? null)"
        :instructor="$curso->instructor?->user ? ($curso->instructor->user->primer_nombre . ' ' . $curso->instructor->user->primer_apellido) : 'Instructor'"
    />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

        <aside class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden h-fit">

            {{-- modulos y lecciones --}}
            <div class="px-5 pt-4 pb-3 border-b border-slate-200">
                <a href="{{ route('student.cursos') }}"
                class="mb-3 inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-[#143D60] shadow-2xs transition hover:border-[#27667B]/40 hover:bg-[#f5f7fb] hover:text-[#27667B]">
                    <i class="bi bi-arrow-left text-sm text-[#27667B]"></i>
                    <span>Volver a Mis Cursos</span>
                </a>
                <h2 class="text-[#0f2b3c] font-bold text-base leading-snug">{{ $curso->titulo }}</h2>

                @if ($matricula)
                    <div class="mt-3">
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span>Progreso del curso</span>
                            <span class="font-bold text-[#0f2b3c]">{{ $porcentaje }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-[#a3d977] transition-all duration-500"
                                 style="width: {{ $porcentaje }}%;"></div>
                        </div>
                    </div>
                @else
                    <p class="mt-2 text-xs text-slate-400">Vista previa del curso</p>
                @endif
            </div>

            {{-- modulos --}}
            <div class="overflow-y-auto max-h-[520px] custom-scrollbar px-3 py-3 space-y-1">
                @forelse ($modulos as $modulo)
                    @php $abierto = $leccionActual && $modulo->lecciones->contains('id', $leccionActual->id); @endphp

                    <details class="group" {{ $abierto ? 'open' : '' }}>
                        {{-- Título del módulo (colapsable, funciona sin JS) --}}
                        <summary class="list-none cursor-pointer select-none flex items-center justify-between gap-2 text-sm font-semibold text-[#0f2b3c] bg-[#f5f7fb] hover:bg-[#eef1f6] rounded-xl px-4 py-3 transition [&::-webkit-details-marker]:hidden">
                            <span class="truncate">{{ $modulo->titulo }}</span>
                            <i class="bi bi-chevron-down text-xs text-slate-400 transition-transform duration-200 group-open:rotate-180"></i>
                        </summary>

                        {{-- Lecciones del módulo --}}
                        <div class="py-1">
                            @foreach ($modulo->lecciones as $item)
                                @if (! $matricula && ! $item->es_preview)
                                    <span class="flex items-center gap-2.5 px-4 py-2.5 rounded-lg text-sm text-slate-400 cursor-not-allowed">
                                        <i class="bi bi-lock-fill text-xs"></i>
                                        <span class="truncate">{{ $loop->iteration }}. {{ $item->titulo }}</span>
                                    </span>
                                @else
                                    @php $activa   = $leccionActual && $leccionActual->id == $item->id; @endphp
                                    @php $completa = in_array($item->id, $completadasArr); @endphp
                                    <a href="{{ route('student.aula', [$curso, $item]) }}"
                                       class="flex items-center gap-2.5 px-4 py-2.5 rounded-lg text-sm transition
                                              {{ $activa ? 'bg-[#eef6e3] font-bold text-[#0f2b3c] border-l-4 border-[#a3d977]' : 'text-slate-600 hover:bg-[#f5f7fb]' }}">
                                        <i class="bi {{ $completa ? 'bi-check-circle-fill text-[#a3d977]' : ($activa ? 'bi-play-circle-fill text-[#173e63]' : 'bi-circle text-slate-300') }} text-sm"></i>
                                        <span class="truncate">{{ $loop->iteration }}. {{ $item->titulo }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </details>
                @empty
                    <p class="px-4 py-6 text-center text-sm text-slate-400">Este curso aún no tiene contenido publicado.</p>
                @endforelse
            </div>
        </aside>

        {{-- contenido + KPIs  --}}
        <section class="lg:col-span-8 space-y-4">

            {{-- KPIs + botón completar --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="flex flex-col justify-center bg-[#eaf1f8] border border-[#d5e2ef] rounded-2xl px-4 h-[52px]">
                    <span class="text-[10px] font-medium text-slate-500 uppercase tracking-wide">Módulos</span>
                    <span class="text-lg font-bold text-[#0f2b3c] leading-tight">{{ $modulosActivos->count() }}</span>
                </div>
                <div class="flex flex-col justify-center bg-[#eef6e3] border border-[#d9ebbf] rounded-2xl px-4 h-[52px]">
                    <span class="text-[10px] font-medium text-slate-500 uppercase tracking-wide">Lecciones</span>
                    <span class="text-lg font-bold text-[#0f2b3c] leading-tight">{{ $hechas }}/{{ $totalLecciones }}</span>
                </div>
                <div class="flex flex-col justify-center bg-[#eaf1f8] border border-[#d5e2ef] rounded-2xl px-4 h-[52px]">
                    <span class="text-[10px] font-medium text-slate-500 uppercase tracking-wide">Progreso</span>
                    <span class="text-lg font-bold text-[#0f2b3c] leading-tight">{{ $porcentaje }}%</span>
                </div>

                {{-- marcar o desmarcar como completa --}}
                <div class="flex items-center">
                    @if ($matricula)
                        @if ($leccionActual && in_array($leccionActual->id, $completadasArr))
                            <form action="{{ route('student.aula.desmarcar', [$curso, $leccionActual]) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit"
                                        class="w-full h-[52px] rounded-2xl bg-[#d9ebbf] hover:bg-[#c8e0a4] text-[#5a7a3a] text-xs font-bold flex items-center justify-center gap-2 transition">
                                    <i class="bi bi-check2-circle"></i> Completada (Desmarcar)
                                </button>
                            </form>
                        @elseif ($leccionActual)
                            <form action="{{ route('student.aula.marcar', [$curso, $leccionActual]) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit"
                                        class="w-full h-[52px] rounded-2xl bg-[#a3d977] hover:bg-[#8fc45f] text-[#0f2b3c] text-xs font-bold flex items-center justify-center gap-2 transition shadow-sm">
                                    <i class="bi bi-check2-circle"></i> Marcar como completada
                                </button>
                            </form>
                        @endif
                    @else
                        <div class="w-full h-[52px] rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center px-3">
                            <span class="text-[11px] text-slate-400 text-center leading-tight">Matricúlate para registrar tu progreso</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- lecciones --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

                @if ($leccionActual)

                    {{-- Encabezado de la lección --}}
                    <div class="px-5 pt-4 pb-3 border-b border-slate-200">
                        <p class="text-xs text-slate-400 mb-0.5">{{ $moduloActual?->titulo }}</p>
                        <h3 class="text-[#0f2b3c] font-bold text-lg leading-snug">{{ $leccionActual->titulo }}</h3>
                    </div>

                    <div class="px-5 pt-4" x-data-lesson-tabs>
                        <div class="flex gap-6 border-b border-slate-200 text-sm font-medium" role="tablist">
                            <button type="button" data-tab="descripcion" aria-selected="true"
                                    class="lesson-tab pb-2 -mb-px border-b-2 border-[#173e63] text-[#0f2b3c] font-semibold transition">
                                Descripción
                            </button>
                            <button type="button" data-tab="recursos" aria-selected="false"
                                    class="lesson-tab pb-2 -mb-px border-b-2 border-transparent text-slate-400 hover:text-[#0f2b3c] transition">
                                Recursos
                            </button>
                            <button type="button" data-tab="tareas" aria-selected="false"
                                    class="lesson-tab pb-2 -mb-px border-b-2 border-transparent text-slate-400 hover:text-[#0f2b3c] transition">
                                Tareas
                            </button>
                        </div>

                        <div class="py-4 text-sm text-slate-600">

                            {{-- Descripcion --}}
                            <div data-tab-panel="descripcion" role="tabpanel">
                                @if ($leccionActual->contenido)
                                    <div style="white-space: pre-line;">{{ $leccionActual->contenido }}</div>
                                @else
                                    <p class="text-slate-400">Esta lección no tiene descripción.</p>
                                @endif
                            </div>

                            {{-- Recursos --}}
                            <div data-tab-panel="recursos" role="tabpanel" class="hidden">
                                <div class="divide-y divide-slate-100">
                                    @forelse ($leccionActual->recursos as $r)
                                        @php $fmt = \App\Models\Recurso::FORMATOS[$r->formato] ?? \App\Models\Recurso::FORMATOS['documento']; @endphp

                                        @if ($r->url_segura)
                                            <a href="{{ $r->url_segura }}" target="_blank" rel="noopener noreferrer"
                                               class="flex items-center justify-between gap-3 py-3 px-2 rounded-lg hover:bg-[#f5f7fb] transition">
                                                <span class="truncate"><i class="bi bi-{{ $fmt['icono'] }} me-2 text-[#173e63]"></i>{{ $r->titulo }}</span>
                                                <i class="bi bi-box-arrow-up-right text-slate-300"></i>
                                            </a>
                                        @elseif ($r->ruta && $matricula)
                                            <a href="{{ route('student.recursos.descargar', $r) }}"
                                               class="flex items-center justify-between gap-3 py-3 px-2 rounded-lg hover:bg-[#f5f7fb] transition">
                                                <span class="truncate">
                                                    <i class="bi bi-{{ $fmt['icono'] }} me-2 text-[#173e63]"></i>{{ $r->titulo }}
                                                    <small class="text-slate-400">({{ $r->tamano_legible }})</small>
                                                </span>
                                                <i class="bi bi-download text-slate-300"></i>
                                            </a>
                                        @else
                                            <div class="flex items-center gap-3 py-3 px-2 text-slate-400">
                                                <i class="bi bi-lock me-2"></i> {{ $r->titulo }}
                                            </div>
                                        @endif
                                    @empty
                                        <p class="text-slate-400 py-2">No hay recursos para esta lección.</p>
                                    @endforelse
                                </div>
                            </div>

                            {{-- tareas --}}
                            <div data-tab-panel="tareas" role="tabpanel" class="hidden">
                                @php
                                    $examen    = $leccionActual->examen;
                                    $ejercicio = $leccionActual->ejercicioCodigo;
                                @endphp

                                @if ($examen)
                                    @php
                                        $esExamenFinal = strtolower($leccionActual->tipo ?? '') === 'taller';

                                        // Si es Examen Final, verificamos que todas las demas lecciones esten completadas
                                        $leccionesPreviasIds = $modulos
                                            ->pluck('lecciones')
                                            ->flatten()
                                            ->where('id', '!=', $leccionActual->id)
                                            ->pluck('id');

                                        $completadasPrevias = $leccionesPreviasIds->intersect($completadasArr)->count();
                                        $examenHabilitado   = ! $esExamenFinal
                                            || $leccionesPreviasIds->isEmpty()
                                            || $completadasPrevias >= $leccionesPreviasIds->count();
                                    @endphp

                                    <div class="border border-slate-200 rounded-2xl p-4 mb-3">
                                        <p class="font-bold text-[#0f2b3c] mb-1">
                                            <i class="bi bi-ui-checks-grid me-2 text-[#173e63]"></i>Examen: {{ $examen->titulo }}
                                        </p>

                                        @if ($examenHabilitado)
                                            <a href="{{ route('student.examen.resolver', $examen->id) }}"
                                            class="inline-flex items-center gap-2 mt-3 px-4 py-2 rounded-xl bg-[#173e63] text-white text-sm font-semibold hover:bg-[#0f2b3c] transition">
                                                <i class="bi bi-pencil-square"></i> Resolver evaluación
                                            </a>
                                        @else
                                            <div class="mt-3">
                                                <button type="button" disabled
                                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-200 text-slate-400 text-sm font-semibold cursor-not-allowed">
                                                    <i class="bi bi-lock-fill"></i> Examen final bloqueado
                                                </button>
                                                <p class="text-xs text-amber-600 font-medium mt-1.5 mb-0">
                                                    Completa el 100% de las lecciones anteriores para habilitar ({{ $completadasPrevias }}/{{ $leccionesPreviasIds->count() }}) para habilitarlo.
                                                </p>
                                            </div>
                                        @endif

                                        <p class="text-xs text-slate-400 mt-3 mb-0">
                                            Puntaje mínimo: {{ $examen->puntaje_minimo }}
                                            &middot; Intentos: {{ $examen->intentos_max }}
                                            &middot; Duración: {{ $examen->duracion_min }} min
                                        </p>
                                    </div>
                                @endif

                                @if ($ejercicio)
                                    <div class="border border-slate-200 rounded-2xl p-4 mb-3">
                                        <p class="font-bold text-[#0f2b3c] mb-1">
                                            <i class="bi bi-code-slash me-2 text-[#173e63]"></i>Ejercicio de código
                                            @if ($ejercicio->lenguaje) ({{ $ejercicio->lenguaje }}) @endif
                                        </p>
                                        <div class="text-xs text-slate-500" style="white-space: pre-line;">{{ $ejercicio->enunciado }}</div>
                                    </div>

                                    @if ($curso->es_programacion)
                                        <x-playground-codigo />
                                    @endif
                                    
                                @endif

                                    
                            </div>
                        </div>
                    </div>

                @else
                    <p class="px-5 py-10 text-center text-sm text-slate-400">Este curso todavía no tiene lecciones publicadas.</p>
                @endif
            </div>
        </section>
    </div>

    {{-- Sección dividida: Agregar comentarios y testimonios del curso --}}
    <section class="pt-6 mt-2 border-t border-slate-200 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-[#0f2b3c] font-bold text-lg leading-snug">Testimonios del curso</h3>
                <p class="text-xs text-slate-400">Comparte tu experiencia con el curso y lee lo que opinan otros estudiantes.</p>
            </div>
        </div>

        {{-- Agregar comentarios --}}
        <x-testimonio-estudiante
            :modo-formulario="true"
            :nombre="$nombreUsuario"
            :foto="$usuarioActual->fotografia ?? null"
            :calificacion="5"
            :ruta-guardar="route('student.testimonios.store', $curso)"
        />

        {{-- Lista de testimonios --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
            @forelse ($testimoniosCurso as $testimonio)
                @php
                    $autor = $testimonio->user ?? $testimonio->estudiante ?? null;
                    $nombreAutor = $autor?->nombre_completo
                        ?: trim(($autor->primer_nombre ?? '') . ' ' . ($autor->primer_apellido ?? ''))
                        ?: ($autor->nombre ?? $autor->name ?? 'Estudiante');
                    $esAutor = $usuarioActual && ((int) ($testimonio->user_id ?? 0) === (int) $usuarioActual->id);
                @endphp

                <x-testimonio-estudiante
                    :testimonio-id="$testimonio->id"
                    :nombre="$nombreAutor"
                    :correo="$autor->email ?? null"
                    :fecha="$testimonio->created_at"
                    :texto="$testimonio->texto ?? ''"
                    :foto="$autor->fotografia ?? null"
                    :calificacion="$testimonio->calificacion ?? 0"
                    :aprobado="(bool) ($testimonio->aprobado ?? false)"
                    :puede-editar="$esAutor"
                    :ruta-actualizar="route('student.testimonios.update', $testimonio)"
                    :ruta-eliminar="route('student.testimonios.destroy', $testimonio)"
                />
            @empty
                <div class="xl:col-span-2 bg-white rounded-3xl border border-slate-200 p-6 text-center text-sm text-slate-400">
                    Aún no hay testimonios publicados en este curso.
                </div>
            @endforelse
        </div>
    </section>
</div>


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

<script>
    (function () {
        const tabs = document.querySelectorAll('[x-data-lesson-tabs] .lesson-tab');

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const target = tab.dataset.tab;
                const wrapper = tab.closest('[x-data-lesson-tabs]');

                wrapper.querySelectorAll('.lesson-tab').forEach(function (t) {
                    const activo = t === tab;
                    t.setAttribute('aria-selected', activo ? 'true' : 'false');
                    t.classList.toggle('border-[#173e63]', activo);
                    t.classList.toggle('border-transparent', !activo);
                    t.classList.toggle('text-[#0f2b3c]', activo);
                    t.classList.toggle('font-semibold', activo);
                    t.classList.toggle('text-slate-400', !activo);
                });

                wrapper.querySelectorAll('[data-tab-panel]').forEach(function (panel) {
                    panel.classList.toggle('hidden', panel.dataset.tabPanel !== target);
                });
            });
        });

        // Selector de estrellas interactivo (crear y editar)
        document.querySelectorAll('[data-rating-picker]').forEach(function (picker) {
            const stars = picker.querySelectorAll('[data-rating-star]');
            const form = picker.closest('form') || picker.closest('[data-testimonio-form-card]')?.querySelector('form');
            const inputs = [
                ...picker.querySelectorAll('[data-rating-input]'),
                ...(form ? [...form.querySelectorAll('[data-rating-input]')] : [])
            ];
            const label = picker.querySelector('[data-rating-label]');

            function paintStars(value) {
                stars.forEach(function (btn) {
                    const starVal = Number(btn.dataset.ratingStar);
                    const icon = btn.querySelector('i');
                    const active = starVal <= value;
                    btn.classList.toggle('text-amber-400', active);
                    btn.classList.toggle('text-slate-300', !active);
                    if (icon) {
                        icon.classList.toggle('bi-star-fill', active);
                        icon.classList.toggle('bi-star', !active);
                    }
                });
                if (label) {
                    label.textContent = value + '/5';
                }
            }

            stars.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const val = Number(btn.dataset.ratingStar);
                    inputs.forEach(function (inp) {
                        inp.value = val;
                    });
                    paintStars(val);
                });
            });
        });

        // Abrir y cerrar edición inline del testimonio
        document.querySelectorAll('.btn-editar-testimonio').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const editBox = document.getElementById(btn.dataset.targetEdit);
                if (editBox) {
                    editBox.classList.toggle('hidden');
                }
            });
        });

        document.querySelectorAll('[data-cancel-edit]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const editBox = document.getElementById(btn.dataset.cancelEdit);
                if (editBox) {
                    editBox.classList.add('hidden');
                }
            });
        });
    })();
</script>
@endsection