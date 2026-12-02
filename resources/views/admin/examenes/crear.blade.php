@extends('layouts.tutor')

@section('title', 'Mis Cursos')
@section('page-title', 'Cursos')

@section('content')

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear examen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
    </style>
</head>
<body class="bg-gray-200 p-4 text-gray-800">

@php
    $preguntas = [
        ['texto' => '¿Qué significa UI en el contexto del diseño?',           'tipo' => 'Opción múltiple'],
        ['texto' => '¿Qué aspecto del diseño de UI se enfoca en…',            'tipo' => 'Opción múltiple'],
        ['texto' => '¿Cómo exportar una imagen desde la herramienta…',        'tipo' => 'Opción múltiple'],
        ['texto' => '¿Qué término se refiere a la disposición de…',           'tipo' => 'Opción múltiple'],
        ['texto' => '¿Por qué es importante mantener la coherencia…',         'tipo' => 'Opción múltiple'],
        ['texto' => 'Al elegir un estilo de dirección para diseñar…',         'tipo' => 'Completar espacios'],
    ];
    $activa = 5; // índice de la pregunta seleccionada
@endphp

<div class="mx-auto flex h-[calc(100vh-2rem)] max-w-6xl flex-col overflow-hidden rounded-2xl bg-white shadow-xl">

    {{--  Barra superior  --}}
    <header class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
        <div class="flex items-center gap-3">
            <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50" aria-label="Volver">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
            </button>
            <span class="text-xs text-gray-400">Editado hace un momento</span>
        </div>

        <div class="flex items-center gap-2 text-sm font-semibold">
            <span class="flex h-5 w-5 items-center justify-center rounded bg-amber-400 text-[10px] text-white">▤</span>
            Fundamentos de Diseño UI y Buenas Prácticas
            <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
        </div>

        <div class="flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-amber-200 text-[10px] font-bold text-amber-800">RF</span>
            <button class="flex h-7 w-7 items-center justify-center rounded-full border border-gray-200 text-gray-500">+</button>
            <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 text-gray-500" aria-label="Ajustes">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/></svg>
            </button>
            <button class="flex items-center gap-1 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium hover:bg-gray-50">
                ▷ Vista previa
            </button>
            <button class="rounded-lg bg-indigo-600 px-4 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">Publicar</button>
        </div>
    </header>

    <div class="flex min-h-0 flex-1">

        {{--  Barra lateral de preguntas --}}
        <aside class="hidden w-64 shrink-0 flex-col border-r border-gray-200 bg-gray-50 p-3 md:flex">
            <div class="mb-3 flex items-center justify-between px-1 text-[11px] font-semibold tracking-wide text-gray-400">
                <span>PREGUNTAS ({{ count($preguntas) }})</span>
                <button class="text-base leading-none text-gray-500 hover:text-indigo-600" aria-label="Agregar pregunta">+</button>
            </div>

            <ul class="flex-1 space-y-2 overflow-y-auto">
                @foreach ($preguntas as $i => $p)
                    <li class="cursor-pointer rounded-xl border bg-white p-3 text-xs
                        {{ $i === $activa ? 'border-indigo-300 ring-1 ring-indigo-200' : 'border-gray-200 hover:border-gray-300' }}">
                        <p class="mb-2 truncate font-medium text-gray-700">
                            <span class="mr-1 text-gray-400">{{ $i + 1 }}</span>{{ $p['texto'] }}
                        </p>
                        <div class="flex items-center justify-between text-[11px] text-gray-500">
                            <span class="flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 12l3 3 5-6"/></svg>
                                {{ $p['tipo'] }}
                            </span>
                            <span>•••</span>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-3 rounded-xl border border-gray-200 bg-white p-3 text-xs">
                <p class="font-semibold text-gray-700">Pantalla de resultados</p>
                <p class="text-[11px] text-gray-400">Define el mensaje de aprobado / reprobado</p>
            </div>
        </aside>

        {{-- ===== area principal ===== --}}
        <main class="flex min-w-0 flex-1 flex-col">

            <div class="border-b border-gray-100 px-5 py-3">
                <div class="flex items-center gap-2 text-sm text-gray-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                    <input type="text" placeholder="Buscar..." class="w-full bg-transparent outline-none placeholder:text-gray-400">
                </div>
            </div>

            <div class="flex-1 space-y-6 overflow-y-auto bg-gray-50 px-5 py-5">

                {{-- Pie de la tarjeta anterior --}}
                <section class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-end gap-4 text-xs text-gray-500">
                        <div>
                            <label class="mb-1 block">Orden aleatorio</label>
                            <select class="w-52 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700">
                                <option>Mantener el orden actual</option>
                                <option>Mezclar opciones</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block">Tiempo estimado</label>
                            <div class="flex items-center rounded-lg border border-gray-200 text-sm">
                                <input type="number" value="2" class="w-14 rounded-l-lg px-3 py-2 outline-none">
                                <span class="border-l border-gray-200 px-3 py-2 text-gray-500">Min</span>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block">Puntos</label>
                            <div class="flex items-center rounded-lg border border-gray-200 text-sm">
                                <input type="number" value="1" class="w-14 rounded-l-lg px-3 py-2 outline-none">
                                <span class="border-l border-gray-200 px-3 py-2 text-gray-500">Pts <span class="text-amber-400">●</span></span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- completar espacios --}}
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <button class="flex items-center gap-2 rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700">
                            Completar espacios
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <span>Obligatoria</span>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" checked class="peer sr-only">
                                <div class="h-5 w-9 rounded-full bg-gray-300 transition peer-checked:bg-emerald-500"></div>
                                <div class="absolute left-0.5 top-0.5 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-4"></div>
                            </label>
                            <button class="rounded-lg border border-gray-200 px-2 py-1 hover:bg-gray-50">•••</button>
                        </div>
                    </div>

                    <p class="mt-4 flex items-center gap-2 text-xs font-semibold text-gray-700">
                        <span class="flex h-4 w-4 items-center justify-center rounded bg-gray-900 text-[9px] text-white">?</span>
                        Pregunta 6<span class="text-red-500">*</span>
                    </p>

                    {{-- Enunciado con espacios --}}
                    <div class="mt-3 rounded-xl bg-gray-100 p-4 text-sm leading-10">
                        Al elegir un estilo de
                        <span class="relative mx-1 inline-block rounded-lg border border-pink-400 bg-pink-50 px-3 py-1.5 leading-normal">
                            <span class="absolute -left-2 -top-2 flex h-4 w-4 items-center justify-center rounded-full bg-indigo-900 text-[9px] font-bold text-white">1</span>
                            Dirección
                        </span>
                        para diseñar dentro de una empresa, el estilo más adecuado suele ser el estilo
                        <span class="relative mx-1 inline-block rounded-lg border border-pink-400 bg-pink-50 px-3 py-1.5 leading-normal">
                            <span class="absolute -left-2 -top-2 flex h-4 w-4 items-center justify-center rounded-full bg-indigo-900 text-[9px] font-bold text-white">2</span>
                            Corporativo
                        </span>.
                    </div>

                    {{-- Botones de respuestas --}}
                    <div class="mt-4 flex flex-wrap gap-3">
                        <button class="rounded-lg border border-dashed border-gray-300 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                            + Agregar respuestas correctas
                        </button>
                        <button class="rounded-lg border border-dashed border-gray-300 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                            + Agregar respuestas incorrectas
                        </button>
                    </div>

                    {{-- Opciones de respuesta --}}
                    <div class="mt-5">
                        <div class="mb-2 flex items-center justify-between text-xs">
                            <span class="font-medium text-gray-600">Opciones de respuesta<span class="text-red-500">*</span></span>
                        </div>

                        <div class="flex min-h-[110px] flex-wrap items-start gap-2 rounded-xl border border-gray-200 p-4">
                            <span class="relative rounded-lg border border-pink-400 bg-pink-50 px-3 py-1.5 text-xs">
                                <span class="absolute -left-2 -top-2 flex h-4 w-4 items-center justify-center rounded-full bg-indigo-900 text-[9px] font-bold text-white">1</span>
                                Dirección
                            </span>
                            <span class="relative rounded-lg border border-pink-400 bg-pink-50 px-3 py-1.5 text-xs">
                                <span class="absolute -left-2 -top-2 flex h-4 w-4 items-center justify-center rounded-full bg-indigo-900 text-[9px] font-bold text-white">2</span>
                                Corporativo
                            </span>
                            <span class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs">Diseño plano</span>

                            <div class="flex items-center gap-2 rounded-lg border border-gray-400 px-3 py-1 text-xs">
                                <input type="text" value="Diseño esqueumórfico" class="w-36 outline-none">
                                <span class="text-gray-400">↵</span>
                                <button class="text-gray-500 hover:text-red-500" aria-label="Eliminar">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Tiempo y puntos --}}
                    <div class="mt-5 flex flex-wrap items-end gap-4 text-xs text-gray-500">
                        <div>
                            <label class="mb-1 block">Tiempo estimado</label>
                            <div class="flex items-center rounded-lg border border-gray-200 text-sm">
                                <input type="number" value="2" class="w-14 rounded-l-lg px-3 py-2 outline-none">
                                <span class="border-l border-gray-200 px-3 py-2 text-gray-500">Min ⏱</span>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block">Puntos</label>
                            <div class="flex items-center rounded-lg border border-gray-200 text-sm">
                                <input type="number" value="1" class="w-14 rounded-l-lg px-3 py-2 outline-none">
                                <span class="border-l border-gray-200 px-3 py-2 text-gray-500">Pts <span class="text-amber-400">●</span></span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Crear nueva pregunta --}}
                <div class="pb-6 text-center">
                    <p class="mb-3 text-xs text-gray-400">Crear nueva pregunta</p>
                    <div class="inline-flex gap-3">
                        <button class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-medium hover:bg-gray-50">✎ Crear desde cero</button>
                        <button class="rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2 text-xs font-medium text-indigo-700 hover:bg-indigo-100">✦ Crear con IA</button>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

</body>
</html>

@endsection