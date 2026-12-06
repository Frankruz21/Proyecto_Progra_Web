<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aula Virtual · UniLearning')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --ul-dark: #0f3a5a;
            --ul-primary: #143D60;
            --ul-accent: #27667B;
            --ul-lime: #a3d977;
            --ul-lime-soft: #eef6e3;
            --ul-bg: #f5f7fb;
        }

        body {
            font-family: 'Nunito', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--ul-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        /* NAVBAR SUPERIOR AZUL OSCURO */
        .aula-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: var(--ul-dark);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            padding: 10px 24px;
            box-shadow: 0 6px 20px rgba(15, 58, 90, 0.22);
        }

        .aula-header-inner {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        /* Marca */
        .aula-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: #ffffff;
            flex-shrink: 0;
        }

        .aula-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--ul-lime);
            color: var(--ul-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .aula-brand-name {
            font-size: 1.05rem;
            font-weight: 800;
            line-height: 1.1;
            color: #ffffff;
            margin: 0;
        }

        .aula-brand-sub {
            font-size: 0.72rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Enlaces centrales */
        .aula-pill-nav {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .aula-pill-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 14px;
            font-size: 0.86rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .aula-pill-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
        }

        .aula-pill-link.active {
            background: var(--ul-lime);
            color: var(--ul-dark);
            font-weight: 800;
        }

        .aula-pill-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 9999px;
            background: var(--ul-dark);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 800;
        }

        /* Acciones derecha */
        .aula-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .aula-icon-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .aula-icon-btn:hover {
            background: rgba(255, 255, 255, 0.16);
            color: var(--ul-lime);
        }

        .aula-notif-dot {
            position: absolute;
            top: 8px;
            right: 9px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 2px solid var(--ul-dark);
        }

        .aula-profile-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 14px;
            padding: 4px 12px 4px 5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .aula-profile-btn:hover {
            background: rgba(255, 255, 255, 0.14);
        }

        .aula-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--ul-lime);
            color: var(--ul-dark);
            font-weight: 800;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .aula-profile-name {
            font-size: 0.82rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            max-width: 150px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .aula-profile-role {
            font-size: 0.7rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
        }

        .aula-mobile-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        /* Offcanvas móvil con el mismo azul */
        .aula-offcanvas {
            background: var(--ul-dark) !important;
            color: #ffffff !important;
            width: 300px !important;
        }

        .aula-offcanvas .aula-pill-link {
            width: 100%;
        }

        /* Contenido principal */
        .aula-main {
            flex: 1;
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 22px 24px 36px;
        }

        /* Footer */
        .aula-footer {
            text-align: center;
            padding: 18px 24px;
            font-size: 0.82rem;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
        }

        @media (max-width: 1199.98px) {
            .aula-pill-nav {
                display: none;
            }
            .aula-mobile-toggle {
                display: inline-flex;
            }
        }

        @media (max-width: 575.98px) {
            .aula-header {
                padding: 10px 14px;
            }
            .aula-main {
                padding: 16px 14px 28px;
            }
            .aula-profile-text {
                display: none;
            }
            .aula-profile-btn {
                padding: 4px;
            }
        }
    </style>

    @stack('styles')
</head>

<body style="color-scheme: light;">

    @php
        $usuario = auth()->user();
        $iniciales = mb_strtoupper(
            mb_substr($usuario->primer_nombre ?? 'E', 0, 1) .
            mb_substr($usuario->primer_apellido ?? 'S', 0, 1)
        );
        $nombreCompleto = collect([
            $usuario->primer_nombre ?? null,
            $usuario->segundo_nombre ?? null,
            $usuario->primer_apellido ?? null,
            $usuario->segundo_apellido ?? null,
        ])->filter()->implode(' ');
    @endphp

    <!-- NAVBAR SUPERIOR -->
    <header class="aula-header">
        <div class="aula-header-inner">

            <!-- Logo -->
            <a href="{{ route('student.dashboard') }}" class="aula-brand">
                <div class="aula-brand-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <div class="aula-brand-name">UniLearning</div>
                    <div class="aula-brand-sub">Aula virtual</div>
                </div>
            </a>

            <!-- Navegación central (Desktop) -->
            <nav class="aula-pill-nav" aria-label="Navegación del estudiante">
                <a href="{{ route('student.dashboard') }}" class="aula-pill-link @yield('active-dashboard')">
                    <i class="bi bi-house"></i>
                    <span>Inicio</span>
                </a>

                <a href="{{ route('catalogo.index') }}" class="aula-pill-link @yield('active-catalogo')">
                    <i class="bi bi-search"></i>
                    <span>Explorar cursos</span>
                </a>

                <a href="{{ route('student.cursos') }}" class="aula-pill-link @yield('active-cursos')">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Mis cursos</span>
                    @hasSection('cursos-count')
                        <span class="aula-pill-badge">@yield('cursos-count')</span>
                    @endif
                </a>

                <a href="{{ route('student.recursos') }}" class="aula-pill-link @yield('active-recursos')">
                    <i class="bi bi-folder2-open"></i>
                    <span>Recursos</span>
                </a>

                <a href="{{ route('student.certificados') }}" class="aula-pill-link @yield('active-certificados')">
                    <i class="bi bi-award"></i>
                    <span>Certificados</span>
                </a>
            </nav>

            <!-- Acciones derecha -->
            <div class="aula-actions">
                <a href="#" class="aula-icon-btn" title="Notificaciones">
                    <i class="bi bi-bell"></i>
                    <span class="aula-notif-dot"></span>
                </a>

                <div class="dropdown">
                    <button class="aula-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="aula-avatar">{{ $iniciales }}</div>
                        <div class="aula-profile-text text-start">
                            <div class="aula-profile-name">{{ $nombreCompleto ?: 'Estudiante' }}</div>
                            <div class="aula-profile-role">{{ $usuario->rol?->nombre ?? 'Usuario' }}</div>
                        </div>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2 mt-2" style="min-width: 240px;">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-bold text-dark small">{{ $nombreCompleto ?: 'Estudiante' }}</div>
                            <div class="text-muted" style="font-size: 11px;">{{ $usuario->email ?? '' }}</div>
                        </li>

                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 @yield('active-perfil')" href="{{ route('student.perfil') }}">
                                <i class="bi bi-person text-[#27667B]"></i>
                                <span>Mi perfil</span>
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 @yield('active-facturas')" href="{{ route('student.facturas') }}">
                                <i class="bi bi-receipt text-[#27667B]"></i>
                                <span>Facturas</span>
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2" href="#" data-bs-toggle="modal" data-bs-target="#modalPostulacionInstructor">
                                <i class="bi bi-mortarboard text-[#27667B]"></i>
                                <span>Enseñar en UniLearning</span>
                            </a>
                        </li>

                        <li><hr class="dropdown-divider my-1"></li>

                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 text-danger fw-semibold"
                               href="#"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-left"></i>
                                <span>Cerrar sesión</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Botón hamburguesa móvil -->
                <button class="aula-mobile-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#aulaMobileMenu" aria-controls="aulaMobileMenu" aria-label="Abrir menú">
                    <i class="bi bi-list"></i>
                </button>
            </div>

        </div>
    </header>

    <!-- MENÚ RESPONSIVO MÓVIL (OFFCANVAS) -->
    <div class="offcanvas offcanvas-end border-0 aula-offcanvas" tabindex="-1" id="aulaMobileMenu" aria-labelledby="aulaMobileMenuLabel">
        <div class="offcanvas-header border-bottom border-white border-opacity-10">
            <div class="d-flex align-items-center gap-2" id="aulaMobileMenuLabel">
                <div class="aula-brand-icon" style="width: 34px; height: 34px; font-size: 17px;">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <span class="fw-bold text-white">UniLearning</span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
            <div class="d-flex flex-column gap-1">
                <small class="text-uppercase fw-bold px-3 mt-1 mb-1" style="font-size: 11px; color: rgba(255,255,255,0.5);">Mi aprendizaje</small>

                <a href="{{ route('student.dashboard') }}" class="aula-pill-link @yield('active-dashboard')">
                    <i class="bi bi-house"></i>
                    <span>Inicio</span>
                </a>

                <a href="{{ route('catalogo.index') }}" class="aula-pill-link @yield('active-catalogo')">
                    <i class="bi bi-search"></i>
                    <span>Explorar cursos</span>
                </a>

                <a href="{{ route('student.cursos') }}" class="aula-pill-link @yield('active-cursos')">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Mis cursos</span>
                </a>

                <a href="{{ route('student.recursos') }}" class="aula-pill-link @yield('active-recursos')">
                    <i class="bi bi-folder2-open"></i>
                    <span>Recursos</span>
                </a>

                <small class="text-uppercase fw-bold px-3 mt-3 mb-1" style="font-size: 11px; color: rgba(255,255,255,0.5);">Mi cuenta</small>

                <a href="{{ route('student.certificados') }}" class="aula-pill-link @yield('active-certificados')">
                    <i class="bi bi-award"></i>
                    <span>Certificados</span>
                </a>

                <a href="{{ route('student.facturas') }}" class="aula-pill-link @yield('active-facturas')">
                    <i class="bi bi-receipt"></i>
                    <span>Facturas</span>
                </a>

                <a href="{{ route('student.perfil') }}" class="aula-pill-link @yield('active-perfil')">
                    <i class="bi bi-person"></i>
                    <span>Perfil</span>
                </a>
            </div>

            <div class="mt-4 pt-3 border-top border-white border-opacity-10">
                <div class="rounded-4 p-3 mb-3" style="background: rgba(255,255,255,0.08);">
                    <div class="fw-bold small mb-1 text-white">
                        <i class="bi bi-mortarboard me-1" style="color: var(--ul-lime);"></i>
                        ¿Quieres enseñar en UniLearning?
                    </div>
                    <p class="small mb-2" style="font-size: 12px; color: rgba(255,255,255,0.72);">
                        Comparte tus conocimientos y forma parte de nuestra comunidad de instructores.
                    </p>
                    <a href="#" class="small fw-bold text-decoration-none" style="color: var(--ul-lime);" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#modalPostulacionInstructor">
                        Postularme ahora <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <a href="#" class="aula-pill-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Cerrar sesión</span>
                </a>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="aula-main">
        @if (session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-3" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-3" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="aula-footer">
        © {{ date('Y') }} UniLearning · Aprende, crece y alcanza tus metas.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>