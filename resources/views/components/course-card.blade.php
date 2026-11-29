@props([
    'titulo' => 'Sin título',
    'descripcion' => null,
    'categoria' => 'General',
    'colorFondo' => '#143D60',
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

    // 14.50 => "14.5", 10.00 => "10"
    $horasTexto = rtrim(rtrim(number_format((float) ($duracionHoras ?? 0), 2, '.', ''), '0'), '.');

    $iconoEstado = match ($estadoClave) {
        'completed' => 'bi-check-circle-fill',
        'pending' => 'bi-hourglass-split',
        default => 'bi-play-circle-fill',
    };
@endphp

{{-- Estilos de la tarjeta: se cargan una sola vez por página y no dependen de Tailwind --}}
@once
    @push('styles')
    <style>
        .ucc {
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #fff;
            border: 1px solid #f1f5f9;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0,0,0,.05);
            transition: transform .3s, box-shadow .3s;
        }
        .ucc:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,.1), 0 8px 10px -6px rgba(0,0,0,.1);
        }
        .ucc-head {
            position: relative;
            padding: 1.5rem;
            color: #fff;
            overflow: hidden;
            min-height: 195px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .ucc-head > img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: .25;
            transition: transform .5s;
        }
        .ucc:hover .ucc-head > img { transform: scale(1.05); }
        .ucc-circle-1, .ucc-circle-2 {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        .ucc-circle-1 { top: -2.5rem; right: -2.5rem; width: 11rem; height: 11rem; background: rgba(255,255,255,.1); }
        .ucc-circle-2 { bottom: -3rem; right: 6rem; width: 8rem; height: 8rem; background: rgba(255,255,255,.05); }
        .ucc-top, .ucc-bottom { position: relative; z-index: 1; }
        .ucc-category {
            display: block;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #e2e8f0;
        }
        .ucc-icon { color: rgba(255,255,255,.9); }
        .ucc-category + .ucc-icon { margin-top: 1rem; }
        .ucc-icon svg { width: 32px; height: 32px; }
        .ucc-bottom {
            margin-top: .75rem;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
        }
        .ucc-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .ucc-title.con-estado { max-width: 65%; }
        .ucc-status {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: .375rem;
            padding: .375rem .75rem;
            border-radius: .75rem;
            background: #fff;
            color: #0F385A;
            font-size: .75rem;
            font-weight: 600;
            box-shadow: 0 1px 2px rgba(0,0,0,.1);
        }
        .ucc-status i { color: #1E5673; font-size: 1rem; }
        .ucc-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 1.5rem;
            background: #fff;
        }
        .ucc-instructor { display: flex; align-items: center; gap: .75rem; }
        .ucc-avatar {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #EEF3F7;
            color: #1E5673;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .ucc-instructor span { font-size: .875rem; font-weight: 500; color: #475569; }
        .ucc-desc {
            margin: .75rem 0 0;
            font-size: .75rem;
            color: #64748b;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .ucc-progress { margin-top: 1.25rem; }
        .ucc-progress-info {
            display: flex;
            justify-content: space-between;
            font-size: .875rem;
            margin-bottom: .5rem;
        }
        .ucc-progress-info span { color: #64748b; }
        .ucc-progress-info strong { color: #1e293b; }
        .ucc-bar { width: 100%; height: 8px; background: #f1f5f9; border-radius: 999px; overflow: hidden; }
        .ucc-bar > div { height: 100%; border-radius: 999px; background: #1E5B74; transition: width .5s; }
        .ucc-meta {
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: .375rem;
            font-size: .75rem;
            color: #64748b;
        }
        .ucc-meta i { font-size: 1rem; color: #94a3b8; }
        .ucc-action { margin-top: auto; padding-top: 1.5rem; }
        .ucc-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: .875rem 1.25rem;
            border-radius: .75rem;
            background: #0D3559;
            color: #fff;
            font-size: .875rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color .15s;
        }
        .ucc-btn:hover { background: #134673; color: #fff; text-decoration: none; }
        .ucc-btn i { transition: transform .15s; }
        .ucc:hover .ucc-btn i { transform: translateX(4px); }
    </style>
    @endpush
@endonce

<div class="ucc">

    {{-- Cabecera con degradado (y portada opcional) --}}
    <div class="ucc-head" style="background: linear-gradient(135deg, {{ $colorFondo }} 0%, #245B7A 100%);">

        @if (! empty($imagen))
            <img src="{{ $imagen }}" alt="{{ $titulo }}">
        @endif

        <div class="ucc-circle-1"></div>
        <div class="ucc-circle-2"></div>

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