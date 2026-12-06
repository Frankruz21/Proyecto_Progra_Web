<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $examen->titulo }} · Evaluación</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Nunito', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#f5f7fb] text-slate-700 antialiased">

@php
    $minimo = $examen->puntaje_minimo;
@endphp

<div x-data="examenResolver()" x-cloak
     data-iniciar-url="{{ route('student.examen.iniciar', $examen) }}"
     data-responder-url="{{ route('student.examen.responder', ['intento' => '__ID__']) }}"
     class="mx-auto max-w-4xl px-4 py-6 md:px-8 md:py-8">

    <a href="{{ $volver }}" class="mb-4 inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-bold text-[#143D60] shadow-xs transition hover:border-[#27667B]/40 hover:bg-[#f5f7fb] hover:text-[#27667B]">
        <i class="bi bi-arrow-left"></i> Volver
    </a>

    {{-- Tarjeta del examen --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-[#f5f7fb] via-white to-[#eef6e3]/45 p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#eef6e3] px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-[#143D60]">
                        <i class="bi bi-award-fill text-[#27667B]"></i> Evaluación
                    </span>
                    <h1 class="mt-2.5 text-xl font-extrabold text-[#0f2b3c] sm:text-2xl">
                        <i class="bi bi-ui-checks me-2 text-[#173e63]"></i>{{ $examen->titulo }}
                    </h1>
                </div>

                @if ($enProgreso)
                    <button type="button" x-on:click="empezar()"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-bold text-white shadow-xs transition hover:bg-amber-600">
                        <i class="bi bi-play-fill text-base"></i> Continuar intento
                    </button>
                @elseif ($restantes > 0)
                    <button type="button" x-on:click="empezar()"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#0f2b3c] px-5 py-2.5 text-sm font-bold text-[#a3d977] shadow-xs transition hover:bg-[#173e63]">
                        <i class="bi bi-play-fill text-base"></i> Empezar
                    </button>
                @else
                    <button type="button" disabled
                            class="inline-flex cursor-not-allowed items-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-400">
                        Sin intentos disponibles
                    </button>
                @endif
            </div>
        </div>

        <div class="p-6">
            <div class="grid gap-3.5 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/80 bg-[#f5f7fb] p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Puntaje mínimo</p>
                        <i class="bi bi-percent text-[#27667B]"></i>
                    </div>
                    <p class="mt-1.5 text-lg font-extrabold text-[#0f2b3c]">{{ $minimo !== null ? rtrim(rtrim(number_format($minimo, 2), '0'), '.') . '%' : 'No definido' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-[#f5f7fb] p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Intentos usados</p>
                        <i class="bi bi-arrow-repeat text-[#27667B]"></i>
                    </div>
                    <p class="mt-1.5 text-lg font-extrabold text-[#0f2b3c]">{{ $intentos->count() }} de {{ $examen->intentos_max }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-[#f5f7fb] p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Mejor puntaje</p>
                        <i class="bi bi-trophy-fill text-[#27667B]"></i>
                    </div>
                    <p class="mt-1.5 text-lg font-extrabold text-[#143D60]">{{ $mejor !== null ? number_format($mejor, 2) . '%' : '—' }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Historial de intentos --}}
    <section class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-base font-extrabold text-[#0f2b3c]">
                <i class="bi bi-clock-history me-2 text-[#173e63]"></i>Mis intentos
            </h2>
            <span class="rounded-full bg-[#f5f7fb] px-3 py-1 text-xs font-bold text-slate-500">
                {{ $intentos->count() }} {{ $intentos->count() === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200/80 bg-[#f5f7fb] text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="rounded-l-xl px-3.5 py-2.5 font-extrabold">Intento</th>
                        <th class="px-3.5 py-2.5 font-extrabold">Fecha</th>
                        <th class="px-3.5 py-2.5 font-extrabold">Puntaje</th>
                        <th class="rounded-r-xl px-3.5 py-2.5 font-extrabold">Resultado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($intentos as $i)
                        <tr class="border-b border-slate-100 transition hover:bg-[#f5f7fb]/60">
                            <td class="px-3.5 py-3 font-bold text-[#0f2b3c]">Intento {{ $i->numero_intento }}</td>
                            <td class="px-3.5 py-3 text-slate-500">{{ $i->fecha_inicio?->format('d/m/Y H:i') }}</td>
                            <td class="px-3.5 py-3 font-bold text-[#143D60]">{{ $i->puntaje !== null ? number_format($i->puntaje, 2) . '%' : '—' }}</td>
                            <td class="px-3.5 py-3">
                                @if ($i->estado === 'en_progreso')
                                    <span class="rounded-full border border-amber-200/80 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">En progreso</span>
                                @elseif ($i->aprobado)
                                    <span class="rounded-full border border-[#a3d977]/60 bg-[#eef6e3] px-3 py-1 text-xs font-bold text-[#143D60]">Aprobado</span>
                                @else
                                    <span class="rounded-full border border-red-200/80 bg-red-50 px-3 py-1 text-xs font-bold text-red-600">No aprobado</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-7 text-center text-sm text-slate-400">Aún no has hecho ningún intento.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Ventana del examen --}}
    <div x-show="abierto" x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-[#0f2b3c]/70 p-3 backdrop-blur-[2px]">
        <div class="flex h-[88vh] w-full max-w-3xl flex-col overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-2xl">

            {{-- título, progreso y aciertos --}}
            <div class="flex items-center justify-between gap-3 border-b border-[#173e63] bg-gradient-to-r from-[#0f2b3c] to-[#143D60] px-5 py-3.5 text-white">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-[#a3d977] ring-1 ring-white/15">
                        <i class="bi bi-ui-checks text-base"></i>
                    </span>
                    <div>
                        <p class="font-extrabold text-white" x-text="examen ? examen.titulo : 'Evaluación'"></p>
                        <p class="text-xs font-semibold text-[#ddeb9d]/85" x-text="intento ? 'Intento ' + intento.numero + ' de ' + intento.max : ''"></p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right" x-show="examen">
                        <div class="mb-1.5 flex justify-end gap-1">
                            <template x-for="(r, i) in resultados" x-bind:key="i">
                                <span class="h-1.5 w-6 rounded-full bg-white/20" x-bind:class="barra(i)"></span>
                            </template>
                        </div>
                        <p class="text-xs font-extrabold text-white">
                            <span x-text="'Pregunta ' + Math.min(actual, examen ? examen.total : actual) + ' de ' + (examen ? examen.total : 0)"></span>
                            <span class="ms-2 inline-flex items-center gap-1 rounded-lg bg-[#a3d977]/20 px-2 py-0.5 text-[#ddeb9d]">
                                <i class="bi bi-check-lg"></i>
                                <span x-text="progreso.aciertos + '/' + (examen ? examen.total : 0)"></span>
                            </span>
                        </p>
                    </div>
                    <button type="button" x-on:click="cerrar()" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-xl text-white/70 transition hover:bg-white/10 hover:text-white" aria-label="Cerrar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            {{-- Conversación --}}
            <div x-ref="chat" class="flex-1 space-y-4 overflow-y-auto bg-[#f5f7fb] p-5">

                <p x-show="cargando" class="py-10 text-center text-sm font-semibold text-slate-400">Preparando tu evaluación…</p>

                <div x-show="error" class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-600 shadow-xs">
                    <span x-text="error"></span>
                    <div class="mt-3">
                        <button type="button" x-on:click="abierto = false"
                                class="cursor-pointer rounded-xl border border-red-200 bg-white px-3.5 py-1.5 text-xs font-bold text-red-600 transition hover:bg-red-50">Cerrar</button>
                    </div>
                </div>

                <template x-for="(m, i) in items" x-bind:key="i">
                    <div>

                        {{-- Pregunta --}}
                        <template x-if="m.tipo === 'pregunta'">
                            <div class="flex gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#143D60] text-[#a3d977] shadow-xs"><i class="bi bi-stars"></i></span>
                                <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-4 text-sm text-[#0f2b3c] shadow-xs">

                                    {{-- Opcion multiple --}}
                                    <template x-if="m.q.tipo !== 'completar_espacios'">
                                        <div>
                                            <p class="font-semibold leading-relaxed" x-text="m.q.enunciado"></p>
                                            <div class="mt-3 space-y-2">
                                                <template x-for="o in m.q.opciones" x-bind:key="o.id">
                                                    <button type="button" x-on:click="elegir(m, o)"
                                                            x-bind:disabled="m.bloqueada"
                                                            x-bind:class="claseOpcion(m, o)"
                                                            x-text="o.texto"></button>
                                                </template>
                                            </div>
                                        </div>
                                    </template>

                                    {{-- Completar espacios --}}
                                    <template x-if="m.q.tipo === 'completar_espacios'">
                                        <div>
                                            <p class="font-medium leading-10">
                                                <template x-for="(seg, k) in m.q.enunciado.split('___')" x-bind:key="k">
                                                    <span>
                                                        <span x-text="seg"></span>
                                                        <template x-if="k < m.q.enunciado.split('___').length - 1">
                                                            <button type="button" x-on:click="quitarSlot(m, k)"
                                                                    x-bind:class="claseSlot(m, k)"
                                                                    x-text="textoSlot(m, k)"></button>
                                                        </template>
                                                    </span>
                                                </template>
                                            </p>
                                            <p class="mt-2 text-xs font-medium text-slate-400">Toca las respuestas para llenar los espacios</p>
                                            <div class="mt-3 flex flex-wrap gap-2">
                                                <template x-for="o in m.q.opciones" x-bind:key="o.id">
                                                    <button type="button" x-on:click="elegirHueco(m, o)"
                                                            x-bind:disabled="m.bloqueada || m.slots.includes(o.id)"
                                                            x-bind:class="claseChip(m, o)"
                                                            x-text="o.texto"></button>
                                                </template>
                                            </div>
                                        </div>
                                    </template>

                                </div>
                            </div>
                        </template>

                        {{-- Lo que eligio el estudiante --}}
                        <template x-if="m.tipo === 'usuario'">
                            <div class="flex justify-end">
                                <div class="max-w-md rounded-2xl border border-[#27667B]/20 bg-[#143D60] px-4 py-2.5 text-sm font-semibold text-white shadow-xs" x-text="m.texto"></div>
                            </div>
                        </template>

                        {{-- Correcto | incorrecto --}}
                        <template x-if="m.tipo === 'feedback'">
                            <div class="flex gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#143D60] text-[#a3d977] shadow-xs"><i class="bi bi-stars"></i></span>
                                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold shadow-xs"
                                     x-bind:class="m.ok ? 'border-[#a3d977]/60 bg-[#eef6e3]/40 text-[#143D60]' : 'border-red-200/80 text-red-600'">
                                    <span x-text="(m.ok ? '✓ ' : '✗ ') + m.texto"></span>
                                    <p class="mt-1 text-xs font-normal text-slate-500" x-show="m.detalle" x-text="m.detalle"></p>
                                </div>
                            </div>
                        </template>

                        {{-- Resultado final --}}
                        <template x-if="m.tipo === 'resultado'">
                            <div class="flex gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0f2b3c] text-[#a3d977] shadow-xs"><i class="bi bi-trophy"></i></span>
                                <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <p class="text-base font-extrabold text-[#0f2b3c]">¡Evaluación completada!</p>
                                    <p class="text-xs font-semibold text-slate-400"
                                       x-text="'Intento ' + m.r.numero_intento + ' de ' + m.r.intentos_max"></p>

                                    <p class="mt-3 text-4xl font-extrabold"
                                       x-bind:class="m.r.aprobado ? 'text-[#143D60]' : 'text-red-500'"
                                       x-text="m.r.puntaje + '%'"></p>

                                    <p class="mt-1 text-sm text-slate-500"
                                       x-text="m.r.aciertos + ' de ' + m.r.total + ' respuestas correctas'"></p>

                                    <span class="mt-3 inline-block rounded-full px-3.5 py-1 text-xs font-extrabold"
                                          x-bind:class="m.r.aprobado ? 'border border-[#a3d977] bg-[#eef6e3] text-[#143D60]' : 'border border-red-200 bg-red-50 text-red-600'"
                                          x-text="m.r.aprobado ? 'Aprobado' : 'No aprobado'"></span>

                                    {{-- Certificado --}}
                                    <template x-if="m.r.certificado">
                                        <div class="mt-4 rounded-2xl border border-[#a3d977] bg-[#eef6e3] p-4 text-sm text-[#0f2b3c]">
                                            <p class="font-extrabold">
                                                <i class="bi bi-patch-check-fill me-1 text-[#27667B]"></i> Certificado emitido
                                            </p>
                                            <p class="mt-1 text-xs font-semibold text-[#143D60]"
                                               x-text="'Código: ' + m.r.certificado.codigo"></p>
                                            <a href="{{ route('student.certificados') }}"
                                               class="mt-2 inline-flex items-center gap-1 text-xs font-extrabold text-[#143D60] underline hover:text-[#27667B]">
                                                Ver mis certificados <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </template>

                                    <div class="mt-4">
                                        <button type="button" x-on:click="cerrar()"
                                                class="cursor-pointer rounded-xl bg-[#0f2b3c] px-5 py-2 text-sm font-bold text-[#a3d977] transition hover:bg-[#173e63]">
                                            Cerrar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Error de red --}}
                        <template x-if="m.tipo === 'error'">
                            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600" x-text="m.texto"></div>
                        </template>

                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/examen-resolver.js') }}"></script>
</body>
</html>