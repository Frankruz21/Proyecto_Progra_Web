@extends('layouts.tutor')
@section('title', 'Crear examen')
@section('page-title', 'Modulos')
@section('content')

@php
    // A dónde volver (botón atrás y después de publicar)
    $volver = url()->previous() === url()->current()
        ? route('admin.cursos.index')
        : url()->previous();

    // Examen ya publicado de esta lección (si existe) para precargarlo
    $examen = $examen ?? null;
    $inicial = $examen ? [
        'id'           => $examen->id,
        'titulo'       => $examen->titulo,
        'intentos_max' => $examen->intentos_max,
        'preguntas'    => $examen->preguntas->map(fn ($p) => [
            'id'        => $p->id,
            'tipo'      => $p->tipo,
            'enunciado' => $p->enunciado,
            'puntaje'   => (float) $p->puntaje,
            'opciones'  => $p->opciones->map(fn ($o) => [
                'id'          => $o->id,
                'texto'       => $o->texto,
                'es_correcta' => (bool) $o->es_correcta,
            ])->values(),
        ])->values(),
    ] : null;
@endphp

<style>
    [x-cloak] { display: none !important; }
</style>

<div x-data="examenEditor()" x-cloak
     data-leccion-id="{{ (int) $leccionId }}"
     data-api-url="{{ url('/api/examenes') }}"
     data-volver-url="{{ $volver }}"
     data-examen="{{ $inicial ? json_encode($inicial) : '' }}"
     class="mx-auto flex h-[calc(100vh-7rem)] max-w-6xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white font-sans text-slate-800 shadow-lg">

    {{-- ===== Barra superior ===== --}}
    <header class="flex items-center justify-between border-b border-slate-200 bg-white px-5 py-3.5">
        <div class="flex items-center gap-3">
            <a href="{{ $volver }}" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-sky-900/30 hover:bg-sky-50 hover:text-sky-950" aria-label="Volver">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
            </a>
            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-500" x-text="examenId ? 'Examen publicado · editando' : 'Borrador sin publicar'"></span>
        </div>

        <div class="flex items-center gap-2.5 text-sm font-semibold text-sky-950">
            <span class="flex h-6 w-6 items-center justify-center rounded-md bg-sky-950 text-xs text-white shadow-sm">▤</span>
            <span class="max-w-xs truncate sm:max-w-md" x-text="examen.titulo.trim() || 'Examen sin título'"></span>
        </div>

        {{-- Guardar cambios --}}
        <button type="button" x-on:click="publicar()" x-bind:disabled="enviando"
                style="background-color: #0f3854; color: #ffffff;"
                class="rounded-lg px-4 py-2 text-xs font-semibold shadow-sm transition hover:opacity-90 disabled:opacity-60">
            <span x-text="enviando ? (examenId ? 'Guardando…' : 'Publicando…') : (examenId ? 'Guardar cambios' : 'Publicar')"></span>
        </button>
    </header>

    <div class="flex min-h-0 flex-1">

        {{-- ===== Barra lateral: preguntas ya hechas ===== --}}
        <aside class="hidden w-64 shrink-0 flex-col border-r border-sky-950/20 bg-sky-950 p-3.5 text-white md:flex">
            <div class="mb-3 flex items-center justify-between px-1 text-[11px] font-semibold tracking-wider text-sky-200/80">
                <span>PREGUNTAS (<span x-text="preguntas.length"></span>)</span>
                <button type="button" x-on:click="nueva()" class="flex h-6 w-6 items-center justify-center rounded-md bg-sky-900 text-base leading-none text-white transition hover:bg-emerald-500" aria-label="Agregar pregunta">+</button>
            </div>

            <ul class="flex-1 space-y-2 overflow-y-auto pr-0.5">
                <template x-for="(p, i) in preguntas" x-bind:key="i">
                    <li x-on:click="editar(i)"
                        class="cursor-pointer rounded-xl border p-3 text-xs transition"
                        x-bind:class="editIndex === i
                            ? 'border-emerald-400 bg-white text-slate-800 shadow-md ring-2 ring-emerald-500/30'
                            : 'border-white/10 bg-sky-900/75 text-slate-100 hover:border-white/25 hover:bg-sky-900'">
                        <p class="mb-2 truncate font-semibold" x-bind:class="editIndex === i ? 'text-sky-950' : 'text-white'">
                            <span class="mr-1.5 font-bold" x-bind:class="editIndex === i ? 'text-sky-700' : 'text-sky-300'" x-text="(i + 1) + '.'"></span><span x-text="p.enunciado"></span>
                        </p>
                        <div class="flex items-center justify-between text-[11px]" x-bind:class="editIndex === i ? 'text-slate-500' : 'text-sky-200/75'">
                            <span class="rounded px-1.5 py-0.5 text-[10px] font-medium" x-bind:class="editIndex === i ? 'bg-sky-50 text-sky-900' : 'bg-white/10 text-sky-100'" x-text="etiquetaTipo(p.tipo)"></span>
                            <button type="button" x-on:click.stop="eliminar(i)" class="transition" x-bind:class="editIndex === i ? 'text-slate-400 hover:text-rose-600' : 'text-sky-200/70 hover:text-rose-300'" aria-label="Eliminar pregunta">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                            </button>
                        </div>
                    </li>
                </template>

                <li x-show="editIndex === null"
                    class="rounded-xl border border-dashed border-sky-300/60 bg-sky-900/50 p-3 text-xs font-medium text-sky-100">
                    <span x-text="preguntas.length + 1"></span> · Nueva pregunta (borrador)
                </li>
            </ul>

            <div class="mt-3 rounded-xl border border-white/10 bg-black/20 p-3 text-xs">
                <p class="font-semibold text-white">Resumen</p>
                <p class="mt-0.5 text-[11px] text-sky-200/80">
                    <span class="font-semibold text-emerald-400" x-text="preguntas.length"></span> pregunta(s) ·
                    <span class="font-semibold text-white" x-text="totalPuntos"></span> punto(s)
                </p>
            </div>
        </aside>

        {{-- ===== Área principal ===== --}}
        <main class="flex min-w-0 flex-1 flex-col">
            <div class="flex-1 space-y-6 overflow-y-auto bg-slate-50 px-5 py-5" x-ref="scroll">

                {{-- Errores --}}
                <div x-show="errores.length" class="rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-700 shadow-sm">
                    <ul class="list-disc space-y-1 pl-4">
                        <template x-for="(e, i) in errores" x-bind:key="i">
                            <li x-text="e"></li>
                        </template>
                    </ul>
                </div>

                {{-- Datos del examen --}}
                <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-end gap-4 text-xs text-slate-600">
                        <div class="min-w-[220px] flex-1">
                            <label class="mb-1.5 block font-semibold text-sky-950">Título del examen<span class="text-rose-500">*</span></label>
                            <input type="text" x-model="examen.titulo" maxlength="255" placeholder="Ej: Fundamentos de Laravel y APIs REST"
                                   class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-sky-700 focus:bg-white focus:ring-2 focus:ring-sky-700/15">
                        </div>
                        <div>
                            <label class="mb-1.5 block font-semibold text-sky-950">Intentos máximos<span class="text-rose-500">*</span></label>
                            <input type="number" min="1" step="1" x-model="examen.intentos_max"
                                   class="w-28 rounded-lg border border-slate-200 bg-slate-50/50 px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-sky-700 focus:bg-white focus:ring-2 focus:ring-sky-700/15">
                        </div>
                    </div>
                </section>

                {{-- Pregunta en edición --}}
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <select x-model="draft.tipo" x-on:change="$nextTick(() => cambiarTipo())"
                                class="rounded-lg border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-sky-950 outline-none transition focus:border-sky-700 focus:bg-white">
                            <option value="opcion_multiple">Opción múltiple</option>
                            <option value="completar_espacios">Completar espacios</option>
                        </select>
                        <span class="rounded-full bg-sky-50 px-2.5 py-0.5 text-xs font-medium text-sky-900" x-show="editIndex !== null">Editando pregunta guardada</span>
                    </div>

                    <p class="mt-4 flex items-center gap-2 text-xs font-bold text-sky-950">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-sky-950 text-[10px] font-bold text-white">?</span>
                        Pregunta <span x-text="numeroActual"></span><span class="text-rose-500">*</span>
                    </p>

                    {{-- Enunciado --}}
                    <textarea x-model="draft.enunciado" rows="3"
                              x-bind:placeholder="draft.tipo === 'completar_espacios'
                                  ? 'Escribe la oración y usa ___ en cada espacio. Ej: El estilo ___ es el más usado en empresas.'
                                  : 'Escribe la pregunta'"
                              class="mt-3 w-full rounded-xl border border-slate-200 bg-slate-50/70 p-3 text-sm text-slate-800 outline-none transition focus:border-sky-700 focus:bg-white focus:ring-2 focus:ring-sky-700/15"></textarea>

                    {{-- ===== Opción múltiple ===== --}}
                    <div class="mt-5" x-show="draft.tipo === 'opcion_multiple'">
                        <div class="mb-2.5 text-xs font-semibold text-slate-700">
                            Opciones de respuesta<span class="text-rose-500">*</span>
                            <span class="ml-2 font-normal text-slate-400">Marca el círculo de la correcta</span>
                        </div>

                        <div class="space-y-2.5">
                            <template x-for="(op, i) in draft.opciones" x-bind:key="i">
                                <div class="flex items-center gap-2.5">
                                    <button type="button" x-on:click="marcarCorrecta(i)"
                                            x-bind:style="op.es_correcta ? 'background-color: #0f3854; border-color: #1a035b; color: #0f3854;' : 'background-color: #ffffff; border-color: #cbd5e1;'"
                                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 transition"
                                            aria-label="Marcar como correcta">
                                        <span x-show="op.es_correcta" class="h-2 w-2 rounded-full bg-white"></span>
                                    </button>
                                    <input type="text" x-model="op.texto" placeholder="Opción"
                                           class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-sky-700 focus:ring-2 focus:ring-sky-700/15">
                                    <button type="button" x-on:click="quitarOpcion(i)" x-show="draft.opciones.length > 2"
                                            class="text-slate-400 transition hover:text-rose-600" aria-label="Quitar opción">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <button type="button" x-on:click="agregarOpcion(false)"
                                class="mt-3 rounded-lg border border-dashed border-sky-800/30 bg-sky-50/40 px-4 py-2 text-xs font-semibold text-sky-950 transition hover:border-sky-800 hover:bg-sky-50">
                            + Agregar opción
                        </button>
                    </div>

                    {{-- ===== Completar espacios ===== --}}
                    <div class="mt-5" x-show="draft.tipo === 'completar_espacios'">

                        {{-- Vista previa del enunciado con los espacios llenos --}}
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-10 text-slate-800" x-show="draft.enunciado.trim()">
                            <template x-for="(seg, i) in segmentos()" x-bind:key="i">
                                <span>
                                    <span x-text="seg"></span>
                                    <template x-if="i < segmentos().length - 1">
                                        <span class="relative mx-1 inline-block rounded-lg border border-sky-700/40 bg-sky-50 px-3 py-1 text-xs font-medium leading-normal text-sky-950">
                                            <span class="absolute -left-2 -top-2 flex h-4 w-4 items-center justify-center rounded-full bg-sky-950 text-[9px] font-bold text-white" x-text="i + 1"></span>
                                            <span x-text="correctas()[i]?.texto || '…'"></span>
                                        </span>
                                    </template>
                                </span>
                            </template>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-3">
                            <button type="button" x-on:click="agregarOpcion(true)"
                                    class="rounded-lg border border-dashed border-emerald-600/40 bg-emerald-50/50 px-4 py-2 text-xs font-semibold text-emerald-700 transition hover:border-emerald-600 hover:bg-emerald-50">
                                + Agregar respuestas correctas
                            </button>
                            <button type="button" x-on:click="agregarOpcion(false)"
                                    class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-sky-800 hover:text-sky-950">
                                + Agregar respuestas incorrectas
                            </button>
                        </div>

                        <div class="mt-5">
                            <div class="mb-2 flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-700">Opciones de respuesta<span class="text-rose-500">*</span></span>
                                <span class="text-slate-400">Las correctas se asignan a los espacios en orden</span>
                            </div>

                            <div class="flex min-h-[90px] flex-wrap items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/40 p-4">
                                <template x-for="(op, i) in draft.opciones" x-bind:key="i">
                                    <div class="relative flex items-center gap-2 rounded-lg border px-3 py-1.5 text-xs font-medium"
                                         x-bind:class="op.es_correcta ? 'border-emerald-500/50 bg-emerald-50 text-slate-800' : 'border-slate-200 bg-white text-slate-700'">
                                        <span x-show="op.es_correcta"
                                              class="absolute -left-2 -top-2 flex h-4 w-4 items-center justify-center rounded-full bg-sky-950 text-[9px] font-bold text-white"
                                              x-text="numeroCorrecta(i)"></span>
                                        <input type="text" x-model="op.texto" placeholder="Respuesta"
                                               class="w-32 bg-transparent outline-none">
                                        <button type="button" x-on:click="quitarOpcion(i)" class="text-slate-400 transition hover:text-rose-600" aria-label="Quitar">×</button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- Puntos + Hecho --}}
                    <div class="mt-6 flex flex-wrap items-end justify-between gap-4 border-t border-slate-100 pt-4">
                        <div class="text-xs text-slate-600">
                            <label class="mb-1.5 block font-semibold text-sky-950">Puntos</label>
                            <input type="number" min="0" step="0.5" x-model="draft.puntaje"
                                   class="w-24 rounded-lg border border-slate-200 bg-slate-50/50 px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-sky-700 focus:bg-white focus:ring-2 focus:ring-sky-700/15">
                        </div>

                        <div class="flex gap-2">
                            <button type="button" x-show="editIndex !== null" x-on:click="nuevaPregunta()"
                                    class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                Cancelar
                            </button>
                            {{-- Botón Hecho --}}
                            <button type="button" x-on:click="hecho()"
                                    style="background-color: #0f3854; color: #ffffff;"
                                    class="rounded-lg px-5 py-2 text-xs font-semibold shadow-sm transition hover:opacity-90">
                                Hecho
                            </button>
                        </div>
                    </div>
                </section>

                <div class="pb-6 text-center">
                    <p class="mb-3 text-xs font-medium text-slate-500">Crear nueva pregunta</p>
                    <button type="button" x-on:click="nueva()"
                            class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-sky-950 shadow-sm transition hover:border-sky-800 hover:bg-sky-50">
                        ✎ Crear desde cero
                    </button>
                </div>

            </div>
        </main>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<script src="{{ asset('js/examen-editor.js') }}"></script>

@endsection