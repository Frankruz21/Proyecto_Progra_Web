@props([
    'curso' => null,
    'nivelNombre' => null,
    'urlCurso' => '#',
    // activo | finalizado | en_carrito | null  (estado del curso para el usuario logueado)
    'estado' => null,
])

@php
    $titulo = data_get($curso, 'titulo', 'Excel desde Cero');
    $descripcionCorta = data_get($curso,
        'descripcion_corta',
        'Domina las hojas de cálculo, fórmulas, funciones y herramientas esenciales de Microsoft Excel.'
    );
    $categoriaNombre = mb_strtoupper(data_get($curso, 'categoria.nombre', 'OFIMÁTICA'));
    $nivelTexto = $nivelNombre ?? data_get($curso, 'nivel.nombre', 'Principiante');
    $instructorNombre = data_get($curso,
        'instructor.nombre',
        data_get($curso, 'instructor.name', 'Instructor de ejemplo')
    );
    $duracionHoras = data_get($curso, 'duracion_horas', 15);
    $precio = (float) data_get($curso, 'precio', 500);
    $portada = data_get($curso, 'portada');

    $iniciales = collect(explode(' ', trim($instructorNombre)))
        ->filter()
        ->take(2)
        ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
        ->implode('') ?: 'IN';

    $precioFormateado = data_get($curso,
        'precio_formateado',
        'L ' . number_format($precio, fmod($precio, 1) > 0 ? 2 : 0, '.', ',')
    );

    $textosEstado = [
        'activo' => 'Ya lo tienes',
        'finalizado' => 'Completado',
        'en_carrito' => 'En tu carrito',
    ];

    $portadaUrl =$portada
        ? (str_starts_with($portada, 'http') ? $portada : asset('storage/' . ltrim($portada, '/')))
        : null;
@endphp

@once
<style>
    .ul-curso-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(15, 35, 58, 0.05);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .ul-curso-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 26px rgba(15, 35, 58, 0.1);
    }

    .ul-curso-banner {
        position: relative;
        height: 195px;
        background-color: #74aa4f;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .ul-curso-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ul-curso-banner-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.12);
    }

    .ul-curso-doc-icon {
        width: 68px;
        height: 68px;
        color: #ffffff;
        opacity: 0.95;
    }

    .ul-curso-nivel-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 2;
        background: #ffffff;
        color: #1e293b;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 5px 13px;
        border-radius: 999px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .ul-curso-estado-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 2;
        background: #DDEB9D;
        color: #143D60;
        font-size: 0.78rem;
        font-weight: 800;
        padding: 5px 13px;
        border-radius: 999px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .ul-curso-estado-badge[data-estado="en_carrito"] {
        background: #ffffff;
        color: #27667B;
    }

    .ul-curso-body {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        padding: 22px;
    }

    .ul-curso-categoria {
        color: #0f5c6e;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .ul-curso-titulo {
        color: #0f172a;
        font-size: 1.2rem;
        font-weight: 800;
        line-height: 1.3;
        margin-bottom: 10px;
    }

    .ul-curso-descripcion {
        color: #64748b;
        font-size: 0.92rem;
        line-height: 1.55;
        margin-bottom: 18px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .ul-curso-instructor {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .ul-curso-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background-color: #d9ea9c;
        color: #1e293b;
        font-size: 0.78rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ul-curso-instructor-nombre {
        color: #475569;
        font-size: 0.88rem;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ul-curso-meta {
        display: flex;
        align-items: center;
        gap: 18px;
        color: #64748b;
        font-size: 0.82rem;
        font-weight: 500;
        margin-bottom: 18px;
    }

    .ul-curso-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .ul-curso-meta-icon {
        width: 15px;
        height: 15px;
        color: #94a3b8;
        flex-shrink: 0;
    }

    .ul-curso-footer {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .ul-curso-precio {
        color: #0b2545;
        font-size: 1.25rem;
        font-weight: 800;
        line-height: 1.1;
    }

    .ul-curso-precio-label {
        color: #94a3b8;
        font-size: 0.75rem;
        margin-top: 2px;
    }

    .ul-curso-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: #0b2545;
        color: #ffffff;
        font-size: 0.86rem;
        font-weight: 700;
        padding: 10px 16px;
        border-radius: 10px;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color 0.2s ease;
    }

    .ul-curso-btn:hover {
        background-color: #153c6b;
        color: #ffffff;
    }
</style>
@endonce

<article {{ $attributes->merge(['class' => 'ul-curso-card']) }}>
    <div class="ul-curso-banner">
        <img
            data-card-portada
            src="{{ $portadaUrl ?? '' }}"
            alt="Portada de {{ $titulo }}"
            class="{{ $portadaUrl ? '' : 'd-none' }}"
        >
        <div data-card-overlay class="ul-curso-banner-overlay {{ $portadaUrl ? '' : 'd-none' }}"></div>

        <svg data-card-fallback-icon class="ul-curso-doc-icon {{ $portadaUrl ? 'd-none' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <path d="M9.5 12.5l5 5M14.5 12.5l-5 5" />
        </svg>

        <span data-card-nivel class="ul-curso-nivel-badge">{{ $nivelTexto }}</span>

        <span data-card-estado
              data-estado="{{ $estado }}"
              class="ul-curso-estado-badge {{ $estado ? '' : 'd-none' }}">{{ $textosEstado[$estado] ?? '' }}</span>
    </div>

    <div class="ul-curso-body">
        <div data-card-categoria class="ul-curso-categoria">{{ $categoriaNombre }}</div>

        <h3 data-card-titulo class="ul-curso-titulo">{{ $titulo }}</h3>

        <p data-card-descripcion class="ul-curso-descripcion">{{ $descripcionCorta }}</p>

        <div class="ul-curso-instructor">
            <span data-card-iniciales class="ul-curso-avatar">{{ $iniciales }}</span>
            <span data-card-instructor class="ul-curso-instructor-nombre">{{ $instructorNombre }}</span>
        </div>

        <div class="ul-curso-meta">
            <span class="ul-curso-meta-item">
                <svg class="ul-curso-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                </svg>
                <span data-card-duracion>{{ $duracionHoras }} horas</span>
            </span>

            <span class="ul-curso-meta-item">
                <svg class="ul-curso-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <polygon points="10 8.5 16 12 10 15.5 10 8.5" />
                </svg>
                <span data-card-modalidad>Online</span>
            </span>
        </div>

        <div class="ul-curso-footer">
            <div>
                <div data-card-precio class="ul-curso-precio">{{ $precioFormateado }}</div>
                <div class="ul-curso-precio-label">Precio del curso</div>
            </div>

            <a data-card-url href="{{ $urlCurso }}" class="ul-curso-btn">
                <span>Ver curso</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>