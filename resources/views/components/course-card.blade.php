@props([
    'titulo' => 'Sin título',
    'descripcion' => null,
    'categoria' => 'General',
    'colorFondo' => null,
    'cursoId' => null,
    'curso' => null,
    'imagen' => null,
    'instructor' => null,
    'estado' => 'En progreso',
    'estadoClave' => 'progress',   // progress | completed | pending (define el ícono de la etiqueta)
    'progreso' => 0,
    'duracionHoras' => null,
    'ruta' => '#',
    'textoBoton' => 'Continuar aprendiendo',
    'mostrarCategoria' => false,
    'mostrarEstado' => false,
    'mostrarProgreso' => false,
    'mostrarInstructor' => false,
    'icono' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />',
])

@php
    $nombreInstructor = $instructor ?: 'Instructor del curso';
    $porcentaje = max(0, min(100, (int) $progreso));

    // Paletas para cursos sin imagen: el color depende del id, así no cambia al recargar
    $paletas = [
        ['#143D60', '#245B7A'], // azul
        ['#0F5132', '#2E8B6E'], // verde
        ['#4A1D6B', '#7B3FA0'], // morado
        ['#7A2E0E', '#C2571A'], // naranja
        ['#5B1A32', '#A63D5E'], // vino
        ['#0B4F5C', '#1B8A9A'], // turquesa
    ];
    $paleta = $paletas[((int) $idCurso) % count($paletas)];
    $desde = $colorFondo ?? $paleta[0];
    $hasta = $colorFondo ? '#245B7A' : $paleta[1];
    $tieneImagen = !empty($imagenCurso);
@endphp

<div class="group flex flex-col rounded-2xl bg-white overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-slate-100">

    {{-- Cabecera superior con degradado / imagen opcional --}}
    <div class="relative p-6 text-white overflow-hidden min-h-[195px] flex flex-col justify-between"
         style="background: linear-gradient(135deg, {{ $desde }} 0%, {{ $hasta }} 100%);">

        {{-- Círculos decorativos: siempre van primero, la imagen los tapa si carga --}}
        <div class="pointer-events-none absolute -top-10 -right-10 w-44 h-44 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -bottom-12 right-24 w-32 h-32 rounded-full bg-white/5"></div>

        @if($tieneImagen)
            {{-- Si la imagen falla, se quitan ella y su oscurecido (el hermano siguiente) --}}
            <img src="{{ $imagenCurso }}" alt="{{ $titulo }}" loading="lazy"
                 onerror="this.nextElementSibling?.remove(); this.remove()"
                 class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
        @endif

        <div class="ucc-top">
            @if ($mostrarCategoria)
                <span class="ucc-category">{{ $categoria }}</span>
            @endif

            <div class="ucc-icon">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    {!! $icono !!}
                </svg>
            </div>
        </div>

        <div class="ucc-bottom">
            <h4 class="ucc-title {{ $mostrarEstado ? 'con-estado' : '' }}">{{ $titulo }}</h4>

            @if ($mostrarEstado)
                <span class="ucc-status">
                    <i class="bi {{ $iconoEstado }}"></i>
                    {{ $estado }}
                </span>
            @endif
        </div>
    </div>

    {{-- Cuerpo blanco --}}
    <div class="ucc-body">

        @if ($mostrarInstructor)
            <div class="ucc-instructor">
                <div class="ucc-avatar"><i class="bi bi-person-fill"></i></div>
                <span>{{ $nombreInstructor }}</span>
            </div>
        @endif

        @if (! empty($descripcion))
            <p class="ucc-desc">{{ $descripcion }}</p>
        @endif

        @if ($mostrarProgreso)
            <div class="ucc-progress">
                <div class="ucc-progress-info">
                    <span>Progreso del curso</span>
                    <strong>{{ $porcentaje }}%</strong>
                </div>
                <div class="ucc-bar">
                    <div style="width: {{ $porcentaje }}%;"></div>
                </div>
            </div>
        @endif

        <div class="ucc-meta">
            <i class="bi bi-clock"></i>
            <span>{{ $horasTexto }} {{ $horasTexto == 1 ? 'hora' : 'horas' }}</span>
        </div>

        <div class="ucc-action">
            <a href="{{ $ruta }}" class="ucc-btn">
                <span>{{ $textoBoton }}</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>