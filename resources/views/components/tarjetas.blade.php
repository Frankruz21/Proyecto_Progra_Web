@props([
    'titulo' => 'Mis Cursos',
    'descripcion' => 'Gestiona tus cursos, organiza módulos y lecciones, y crea evaluaciones para acompañar el progreso de tus estudiantes.',
    'etiqueta' => 'Panel de Instructores · UniLearning',
    'items' => [
        [
            'icono' => 'bi-journal-bookmark-fill',
            'imagen' => null,
            'texto' => 'Módulos',
            'destacado' => false,
        ],
        [
            'icono' => 'bi-mortarboard-fill',
            'imagen' => null,
            'texto' => 'Aula Tutor',
            'destacado' => true,
        ],
        [
            'icono' => 'bi-ui-checks',
            'imagen' => null,
            'texto' => 'Exámenes',
            'destacado' => false,
        ],
    ],
])

<style>
    .ul-hero-banner {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        background: linear-gradient(115deg, #143D60 0%, #27667B 68%, #1e546b 100%);
        color: #ffffff;
        padding: 1.65rem 2rem;
        box-shadow: 0 8px 24px rgba(20, 61, 96, 0.14);
        margin-bottom: 1.25rem;
    }

    .ul-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #DDEB9D;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
        margin-bottom: 0.6rem;
    }

    .ul-hero-title {
        color: #ffffff !important;
        font-weight: 700;
        font-size: 1.65rem;
        line-height: 1.2;
        margin-bottom: 0.4rem;
    }

    .ul-hero-subtitle {
        color: rgba(255, 255, 255, 0.88);
        font-size: 0.92rem;
        max-width: 640px;
        margin-bottom: 0;
    }

    .ul-visual-stack {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.85rem;
    }

    .ul-visual-card {
        background-color: rgba(255, 255, 255, 0.13);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 14px;
        padding: 0.65rem;
        width: 86px;
        height: 86px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        transition: transform 0.2s ease;
    }

    .ul-visual-card:hover {
        transform: translateY(-3px);
    }

    .ul-visual-card.featured {
        width: 104px;
        height: 104px;
        background-color: rgba(221, 235, 157, 0.2);
        border-color: rgba(160, 200, 120, 0.65);
    }

    .ul-visual-icon {
        font-size: 1.55rem;
        color: #DDEB9D;
        line-height: 1;
        margin-bottom: 0.35rem;
    }

    .ul-visual-card.featured .ul-visual-icon {
        font-size: 2rem;
        color: #A0C878;
    }

    .ul-visual-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: #ffffff;
    }
</style>

<div class="ul-hero-banner">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            @if($etiqueta)
                <span class="ul-hero-badge">
                    <i class="bi bi-stars"></i>
                    {{ $etiqueta }}
                </span>
            @endif

            <h3 class="ul-hero-title">
                {{ $titulo }}
            </h3>

            <p class="ul-hero-subtitle">
                {{ $descripcion }}
            </p>
        </div>

        <div class="col-lg-4 d-none d-lg-block">
            <div class="ul-visual-stack">
                @foreach($items as $item)
                    <div class="ul-visual-card {{ !empty($item['destacado']) ? 'featured' : '' }}">
                        @if(!empty($item['imagen']))
                            <img src="{{ $item['imagen'] }}"
                                 alt="{{ $item['texto'] ?? '' }}"
                                 class="mb-1 rounded-3"
                                 style="width: 44px; height: 44px; object-fit: cover; border: 2px solid #A0C878;"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                            <i class="bi {{ $item['icono'] ?? 'bi-grid' }} ul-visual-icon" style="display:none;"></i>
                        @else
                            <i class="bi {{ $item['icono'] ?? 'bi-grid' }} ul-visual-icon"></i>
                        @endif

                        @if(!empty($item['texto']))
                            <span class="ul-visual-label">{{ $item['texto'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>