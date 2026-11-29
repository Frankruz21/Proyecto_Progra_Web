<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $curso->titulo }} - Aula Virtual | UniLearning</title>
    <!-- Bootstrap 5 y Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --unilearning-primary: #143D60;
            --unilearning-accent: #A0C878;
            --unilearning-light: #DDEB9D;
            --bg-body: #f4f6f9;
        }
        body {
            background-color: var(--bg-body);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header-aula {
            background-color: var(--unilearning-primary);
            color: white;
            padding: 15px 30px;
            border-radius: 0 0 20px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        .sidebar-aula {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            height: fit-content;
        }
        .sidebar-aula .course-title {
            font-weight: bold;
            color: var(--unilearning-primary);
            font-size: 1.1rem;
        }
        .progress {
            height: 8px;
            background-color: #e9ecef;
        }
        .progress-bar {
            background-color: var(--unilearning-accent);
        }
        .module-title {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 15px;
            margin-bottom: 5px;
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }
        .lesson-item {
            padding: 8px 10px;
            border-radius: 5px;
            font-size: 0.9rem;
            color: #555;
            display: flex;
            align-items: center;
            text-decoration: none;
            margin-bottom: 2px;
        }
        .lesson-item:hover {
            background-color: #f1f1f1;
        }
        .lesson-item.active {
            background-color: var(--unilearning-light);
            color: var(--unilearning-primary);
            font-weight: 600;
        }
        .lesson-item i {
            margin-right: 10px;
            color: var(--unilearning-accent);
        }
        .video-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .video-player {
            background-color: #000;
            border-radius: 10px;
            aspect-ratio: 16/9;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 15px;
        }
        .video-player img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.7;
        }
        .video-controls {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            padding: 15px;
            display: flex;
            align-items: center;
            color: white;
            gap: 15px;
        }
        .btn-completar {
            background-color: var(--unilearning-accent);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-completar:hover {
            background-color: #8cb366;
            color: white;
        }
        .nav-tabs .nav-link {
            color: #666;
            border: none;
            border-bottom: 2px solid transparent;
        }
        .nav-tabs .nav-link.active {
            color: var(--unilearning-primary);
            border-bottom: 2px solid var(--unilearning-primary);
            background: transparent;
            font-weight: 600;
        }
            .video-player iframe { width: 100%; height: 100%; border: 0; }
        .lesson-item i.bi-circle { color: #b6c2cf; }
    </style>
</head>
<body>

    <!-- Header Superior -->
    <div class="header-aula">
        <i class="bi bi-play-circle fs-3 me-3"></i>
        <h4 class="mb-0 fw-bold">Aula Virtual - Visor de Lecciones</h4>
    </div>

    <div class="container-fluid px-4 pb-5">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <div class="row g-4">

            <!-- Columna Izquierda: Sidebar del Curso -->
            <div class="col-lg-3 col-md-4">
                <div class="sidebar-aula">
                    <a href="{{ route('student.cursos') }}" class="text-muted text-decoration-none small mb-3 d-block">
                        <i class="bi bi-arrow-left"></i> Volver a Mis Cursos
                    </a>

                    <h5 class="course-title mb-2">{{ $curso->titulo }}</h5>

                    @if ($matricula)
                        <div class="d-flex justify-content-between text-muted small mb-1">
                            <span>Progreso del curso</span>
                            <span class="fw-bold">{{ $porcentaje }}%</span>
                        </div>
                        <div class="progress mb-4">
                            <div class="progress-bar" role="progressbar" style="width: {{ $porcentaje }}%;"
                                 aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    @else
                        <div class="small text-muted mb-4">Vista previa del curso</div>
                    @endif

                    @forelse ($modulos as $modulo)
                        @php $abierto = $actual && $modulo->lecciones->contains('id', $actual->id); @endphp

                        <div class="module-title" data-bs-toggle="collapse"
                             data-bs-target="#modulo-{{ $modulo->id }}"
                             aria-expanded="{{ $abierto ? 'true' : 'false' }}">
                            {{ $modulo->titulo }} <i class="bi bi-chevron-down"></i>
                        </div>

                        <div class="collapse {{ $abierto ? 'show' : '' }}" id="modulo-{{ $modulo->id }}">
                            @foreach ($modulo->lecciones as $item)
                                @if (! $matricula && ! $item->es_preview)
                                    <span class="lesson-item text-muted">
                                        <i class="bi bi-lock-fill"></i> {{ $loop->iteration }}. {{ $item->titulo }}
                                    </span>
                                @else
                                    <a href="{{ route('student.aula', [$curso, $item]) }}"
                                       class="lesson-item {{ $actual && $actual->id == $item->id ? 'active' : '' }}">
                                        <i class="bi {{ in_array($item->id, $completadas) ? 'bi-check-circle-fill' : 'bi-circle' }}"></i>
                                        {{ $loop->iteration }}. {{ $item->titulo }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Este curso aún no tiene contenido publicado.</p>
                    @endforelse
                </div>
            </div>

            <!-- Columna Derecha: Contenido de la Lección -->
            <div class="col-lg-9 col-md-8">
                <div class="video-container">

                    @if ($actual)

                        <!-- Breadcrumb -->
                        <div class="text-muted small mb-3">
                            <span class="fw-bold text-dark">{{ $moduloActual?->titulo }}</span> <br>
                            <span class="fs-5 text-dark fw-bold">{{ $actual->titulo }}</span>
                        </div>

                        <!-- Contenido principal de la lección -->
                        @if ($embed)
                            <div class="video-player">
                                <iframe src="{{ $embed }}" title="{{ $actual->titulo }}"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                            </div>
                        @elseif ($enlace)
                            <div class="alert alert-light border d-flex justify-content-between align-items-center mb-3">
                                <span><i class="bi bi-link-45deg me-2"></i>Esta lección tiene contenido externo.</span>
                                <a href="{{ $enlace }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                                    Abrir contenido <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        @elseif ($actual->tipo === 'video')
                            <div class="alert alert-secondary mb-3">Esta lección aún no tiene video disponible.</div>
                        @endif

                        <!-- Pestañas (Tabs) -->
                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="descripcion-tab" data-bs-toggle="tab" data-bs-target="#descripcion" type="button" role="tab">Descripción</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="recursos-tab" data-bs-toggle="tab" data-bs-target="#recursos" type="button" role="tab">Recursos</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tareas-tab" data-bs-toggle="tab" data-bs-target="#tareas" type="button" role="tab">Tareas</button>
                            </li>
                        </ul>

                        <!-- Contenido de las Pestañas -->
                        <div class="tab-content" id="myTabContent">

                            <!-- Descripción -->
                            <div class="tab-pane fade show active" id="descripcion" role="tabpanel">
                                @if ($actual->contenido)
                                    <div class="text-muted" style="white-space: pre-line;">{{ $actual->contenido }}</div>
                                @else
                                    <p class="text-muted">Esta lección no tiene descripción.</p>
                                @endif
                            </div>

                            <!-- Recursos -->
                            <div class="tab-pane fade" id="recursos" role="tabpanel">
                                <div class="list-group list-group-flush">
                                    @forelse ($actual->recursos as $r)
                                        @php $fmt = \App\Models\Recurso::FORMATOS[$r->formato] ?? \App\Models\Recurso::FORMATOS['documento']; @endphp

                                        @if ($r->url_segura)
                                            <a href="{{ $r->url_segura }}" target="_blank" rel="noopener noreferrer"
                                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                <span><i class="bi bi-{{ $fmt['icono'] }} me-2"></i> {{ $r->titulo }}</span>
                                                <i class="bi bi-box-arrow-up-right"></i>
                                            </a>
                                        @elseif ($r->ruta && $matricula)
                                            <a href="{{ route('student.recursos.descargar', $r) }}"
                                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                <span>
                                                    <i class="bi bi-{{ $fmt['icono'] }} me-2"></i> {{ $r->titulo }}
                                                    <small class="text-muted">({{ $r->tamano_legible }})</small>
                                                </span>
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @else
                                            <div class="list-group-item text-muted">
                                                <i class="bi bi-lock me-2"></i> {{ $r->titulo }}
                                            </div>
                                        @endif
                                    @empty
                                        <p class="text-muted small mb-0">No hay recursos para esta lección.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Tareas -->
                            <div class="tab-pane fade" id="tareas" role="tabpanel">
                                @php
                                    $examen = $actual->examen;
                                    $ejercicio = $actual->ejercicioCodigo;
                                @endphp

                                @if ($examen)
                                    <div class="border rounded p-3 mb-3">
                                        <div class="fw-bold mb-1">
                                            <i class="bi bi-ui-checks-grid me-2"></i>Examen: {{ $examen->titulo }}
                                        </div>
                                        <div class="small text-muted">
                                            Puntaje mínimo: {{ $examen->puntaje_minimo }}
                                            &middot; Intentos permitidos: {{ $examen->intentos_max }}
                                            &middot; Duración: {{ $examen->duracion_min }} min
                                        </div>
                                    </div>
                                @endif

                                @if ($ejercicio)
                                    <div class="border rounded p-3 mb-3">
                                        <div class="fw-bold mb-1">
                                            <i class="bi bi-code-slash me-2"></i>Ejercicio de código
                                                @if ($ejercicio->lenguaje) 
                                                    ({{ $ejercicio->lenguaje }})
                                                @endif
                                        </div>
                                        <div class="small text-muted" style="white-space: pre-line;">{{ $ejercicio->enunciado }}</div>
                                    </div>
                                @endif

                                @if (! $examen && ! $ejercicio)
                                    <p class="text-muted small">No hay tareas asignadas para esta lección.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Botón de Completar -->
                        @if ($matricula)
                            <div class="d-flex justify-content-end mt-4 border-top pt-4">
                                @if (in_array($actual->id, $completadas))
                                    <button type="button" class="btn-completar" disabled style="opacity: .7; cursor: default;">
                                        <i class="bi bi-check2-circle"></i> Lección completada
                                    </button>
                                @else
                                    <form action="{{ route('student.aula.completar', [$curso, $actual]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-completar">
                                            <i class="bi bi-check2-circle"></i> Marcar como completada
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <div class="alert alert-info mt-4 mb-0">
                                Estás viendo una vista previa. Matricúlate en el curso para registrar tu progreso.
                            </div>
                        @endif

                    @else
                        <p class="text-muted mb-0">Este curso todavía no tiene lecciones publicadas.</p>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>