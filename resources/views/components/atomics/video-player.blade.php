@props([
    'tituloCurso' => 'Curso',
    'descripcion' => null,
    'categoria'   => null,
    'titulo'      => 'Selecciona una lección',
    'imagenFondo' => null,
    'urlVideo'    => null,
    'curso'       => null,
    'instructor'  => null,
    'iniciales'   => null,
])

@php
    $nombreInstructor = $instructor
        ?? $curso?->instructor?->name
        ?? $curso?->instructor?->nombre
        ?? 'Instructor';

    $partesNombre = preg_split('/\s+/', trim($nombreInstructor));
    $inicialesCalculadas = count($partesNombre) >= 2
        ? mb_strtoupper(mb_substr($partesNombre[0], 0, 1) . mb_substr(end($partesNombre), 0, 1))
        : mb_strtoupper(mb_substr($nombreInstructor, 0, 2));

    $iniciales = $iniciales ?: $inicialesCalculadas;
@endphp

{{-- Un solo escenario: video (o portada) al fondo y todo lo demás encima --}}
<div class="relative w-full h-[440px] md:h-[500px] overflow-hidden rounded-3xl shadow-xl bg-gradient-to-br from-[#1a4a6e] via-[#206080] to-[#2f7a94] text-white">

    @if($urlVideo)
        <iframe
            class="absolute inset-0 w-full h-full"
            src="{{ $urlVideo }}"
            title="Reproductor de video"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
        </iframe>
        {{-- Degradado superior para que el título se lea sobre cualquier video --}}
        <div class="absolute inset-x-0 top-0 h-36 bg-gradient-to-b from-[#0f2b3c]/80 to-transparent pointer-events-none"></div>
    @else
        {{-- Portada solo si existe; si la imagen falla se quita y queda el degradado azul --}}
        @if($imagenFondo)
            <img src="{{ $imagenFondo }}" alt="" aria-hidden="true" onerror="this.remove()"
                 class="absolute inset-0 w-full h-full object-cover pointer-events-none">
        @endif
        <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="absolute -bottom-24 left-1/3 w-80 h-80 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0f2b3c]/75 via-[#0f2b3c]/10 to-[#0f2b3c]/50 pointer-events-none"></div>
    @endif

    {{-- Capa de contenido encima del video; solo los botones reciben clics --}}
    <div class="absolute inset-0 z-10 flex flex-col p-4 md:p-6 pointer-events-none {{ $urlVideo ? 'pb-16' : '' }}">

        {{-- Arriba: título del curso (izq) + descripción y volver (der) --}}
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div class="max-w-2xl">
                @if($categoria)
                    <p class="text-xs font-semibold text-[#a3d977] drop-shadow">{{ $categoria }}</p>
                @endif
                <h1 class="text-2xl md:text-4xl font-bold leading-tight drop-shadow-lg">{{ $tituloCurso }}</h1>
            </div>

            <div class="md:w-80 flex flex-col items-start md:items-end gap-3">
                @if($descripcion)
                    <p class="text-xs leading-relaxed text-white bg-[#0f2b3c]/60 backdrop-blur-md border border-white/20 rounded-xl p-3">
                        {{ $descripcion }}
                    </p>
                @endif
                <div class="pointer-events-auto">
                    <x-atomics.expand-button
                        texto="Volver" icono="bi-arrow-left" onclick="window.history.back()"
                    />
                </div>
            </div>
        </div>

        {{-- Abajo: lección + botones (sin video) y franja del instructor --}}
        <div class="mt-auto flex flex-col gap-4">
            @unless($urlVideo)
                <div>
                    <h2 class="text-2xl md:text-4xl font-bold mb-4 leading-tight max-w-xl drop-shadow-lg">{{ $titulo }}</h2>

                    <div class="flex items-center gap-3 md:gap-4 pointer-events-auto">
                        <button class="flex items-center gap-2 bg-white text-[#0f2b3c] px-6 py-2.5 rounded-full font-semibold hover:bg-slate-100 transition">
                            <i class="bi bi-play-fill text-xl"></i> Start
                        </button>
                        <button class="flex items-center gap-2 bg-transparent border border-white/50 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-white/10 transition">
                            <i class="bi bi-journal-text"></i> Guidebook
                        </button>
                        <button class="w-10 h-10 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/30 transition">
                            <i class="bi bi-bookmark-fill"></i>
                        </button>

                        <div class="ml-auto flex gap-2">
                            <button class="w-10 h-10 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button class="w-10 h-10 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endunless

            <div class="flex items-center gap-3 w-full md:w-fit md:min-w-[280px] bg-[#0f2b3c]/60 backdrop-blur-md border border-white/20 rounded-2xl px-4 py-3">
                <div class="w-11 h-11 rounded-full bg-[#a3d977]/25 border border-[#a3d977] flex items-center justify-center text-[#a3d977] font-bold text-sm shrink-0">
                    {{ $iniciales }}
                </div>
                <div class="leading-tight">
                    <p class="text-[11px] font-medium text-[#a3d977]">Instructor</p>
                    <h3 class="text-white font-bold text-sm">{{ $nombreInstructor }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>