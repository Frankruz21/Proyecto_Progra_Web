<!DOCTYPE html>
<html lang="es" data-lte-color-mode="off">

<head>
    <meta charset="UTF-8" content="only light">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="only light">

    <title>@yield('title', 'Panel de administración') | UniLearning</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- CSS y JavaScript del proyecto --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --ul-blue: #143D60;
            --ul-petroleum: #27667B;
            --ul-green: #A0C878;
            --ul-light-green: #DDEB9D;
            --ul-bg: #f5f7fa;
            --ul-text: #25364a;
            --ul-muted: #7b8794;
            --ul-sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--ul-bg);
            color: var(--ul-text);
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        /* SIDEBAR */

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--ul-sidebar-width);
            height: 100vh;
            background: var(--ul-blue);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1050;
            transition: transform .3s ease;
        }

        .admin-brand {
            height: 85px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            text-decoration: none;
            color: white;
        }

        .admin-brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: var(--ul-green);
            color: var(--ul-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .admin-brand-text {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .admin-brand-subtitle {
            display: block;
            color: rgba(255,255,255,.65);
            font-size: 10px;
            letter-spacing: .3px;
            font-weight: 400;
        }

        .admin-sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding: 20px 12px;
        }

        .admin-menu-label {
            color: rgba(255,255,255,.48);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 18px 12px 8px;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: rgba(255,255,255,.82);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all .2s ease;
        }

        .admin-nav-link i {
            font-size: 17px;
            width: 21px;
            text-align: center;
        }

        .admin-nav-link:hover {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .admin-nav-link.active {
            background: var(--ul-green);
            color: var(--ul-blue);
            font-weight: 700;
        }

        .admin-sidebar-bottom {
            padding: 15px 12px;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .admin-help-card {
            background: rgba(255,255,255,.08);
            border-radius: 12px;
            padding: 13px;
            margin-bottom: 12px;
        }

        .admin-help-card i {
            color: var(--ul-light-green);
            font-size: 18px;
        }

        .admin-help-card strong {
            display: block;
            font-size: 12px;
            margin-top: 7px;
        }

        .admin-help-card p {
            color: rgba(255,255,255,.65);
            font-size: 10px;
            margin: 4px 0 0;
        }

        .admin-logout {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        /* MAIN */

        .admin-main {
            margin-left: var(--ul-sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */

        .admin-topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e9edf1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-menu-toggle {
            display: none;
            border: none;
            background: transparent;
            color: var(--ul-blue);
            font-size: 23px;
            padding: 4px;
        }

        .admin-page-heading h1 {
            color: var(--ul-blue);
            font-size: 19px;
            font-weight: 700;
            margin: 0;
        }

        .admin-page-heading p {
            color: var(--ul-muted);
            font-size: 11px;
            margin: 3px 0 0;
        }

        .admin-topbar-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .admin-notification {
            color: var(--ul-muted);
            font-size: 19px;
            text-decoration: none;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .admin-avatar {
            width: 41px;
            height: 41px;
            border-radius: 50%;
            background: #eaf1f8;
            color: var(--ul-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .admin-profile-name {
            color: var(--ul-blue);
            font-size: 12px;
            font-weight: 700;
        }

        .admin-profile-role {
            color: var(--ul-muted);
            font-size: 10px;
            margin-top: 2px;
        }

        /* CONTENT */

        .admin-content {
            flex: 1;
            width: 100%;
            max-width: 1600px;
            padding: 32px 35px;
            margin: 0 auto;
        }

        .admin-content .alert {
            border-radius: 10px;
            font-size: 13px;
        }

        /* FOOTER */

        .admin-footer {
            background: white;
            border-top: 1px solid #e9edf1;
            padding: 17px 35px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--ul-muted);
            font-size: 11px;
        }

        .admin-footer strong {
            color: var(--ul-blue);
        }

        /* OVERLAY */

        .admin-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 1040;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-sidebar-overlay.show {
                display: block;
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-menu-toggle {
                display: block;
            }

            .admin-content {
                padding: 25px 22px;
            }
        }

        @media (max-width: 576px) {
            .admin-topbar {
                height: 68px;
                padding: 0 16px;
            }

            .admin-page-heading h1 {
                font-size: 15px;
            }

            .admin-page-heading p {
                display: none;
            }

            .admin-topbar-right {
                gap: 12px;
            }

            .admin-profile {
                gap: 0;
            }

            .admin-profile-information {
                display: none;
            }

            .admin-avatar {
                width: 36px;
                height: 36px;
            }

            .admin-content {
                padding: 20px 15px;
            }

            .admin-footer {
                padding: 15px;
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- OVERLAY PARA MÓVILES --}}
    <div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar" id="adminSidebar">

        <a href="{{ route('manager.dashboard') }}" class="admin-brand">
            <div class="admin-brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div>
                <div class="admin-brand-text">UniLearning</div>
                <span class="admin-brand-subtitle">Panel de administración</span>
            </div>
        </a>

        <div class="admin-sidebar-content">

            <div class="admin-menu-label">GENERAL</div>

            <a href="{{ route('manager.dashboard') }}"
               class="admin-nav-link {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>

            <div class="admin-menu-label">GESTIÓN ACADÉMICA</div>

            <a href="{{ route('manager.cursos.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.cursos.*', 'admin.lecciones.*', 'admin.modulos.*') ? 'active' : '' }}">
                <i class="bi bi-book-fill"></i>
                Cursos
            </a>

            <a href="{{ route('manager.usuarios.index') }}" class="admin-nav-link">
                <i class="bi bi-people-fill"></i>
                Usuarios
            </a>

            <a href="{{ route('manager.postulaciones.index') }}" class="admin-nav-link">
                <i class="bi bi-person-check-fill"></i>
                Postulaciones
            </a>

            <a href="{{ route('manager.categorias.index') }}" class="admin-nav-link">
                <i class="bi bi-tags-fill"></i>
                Categorías
            </a>

            <div class="admin-menu-label">PAGOS Y FACTURACIÓN</div>

            <a href="{{ route('manager.pagos.index') }}"
               class="admin-nav-link {{ request()->routeIs('manager.pagos.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-fill"></i>
                Pagos
            </a>

            <a href="{{ route('manager.facturas.index') }}"
               class="admin-nav-link {{ request()->routeIs('manager.facturas.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                Facturas
            </a>

            <a href="{{ route('manager.cai.index') }}"
               class="admin-nav-link {{ request()->routeIs('manager.cai.*') ? 'active' : '' }}">
                <i class="bi bi-upc-scan"></i>
                Rangos CAI
            </a>

            <a href="{{ route('manager.reportes.libro-ventas') }}"
               class="admin-nav-link {{ request()->routeIs('manager.reportes.libro-ventas*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                Libro de ventas
            </a>

            <a href="{{ route('manager.reportes.correlativos') }}"
               class="admin-nav-link {{ request()->routeIs('manager.reportes.correlativos') ? 'active' : '' }}">
                <i class="bi bi-list-check"></i>
                Control de correlativos
            </a>

            <div class="admin-menu-label">ADMINISTRACIÓN</div>

            <a href="{{ route('manager.cupones.index') }}" class="admin-nav-link">
                <i class="bi bi-ticket-perforated-fill"></i>
                Cupones
            </a>

        </div>

        <div class="admin-sidebar-bottom">

            <div class="admin-help-card">
                <i class="bi bi-shield-check"></i>
                <strong>Administración UniLearning</strong>
                <p>Gestiona y supervisa la plataforma educativa.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="admin-nav-link admin-logout">
                    <i class="bi bi-box-arrow-left"></i>
                    Cerrar sesión
                </button>
            </form>

        </div>

    </aside>

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <div class="admin-topbar-left">

                <button type="button" class="admin-menu-toggle" id="adminMenuToggle">
                    <i class="bi bi-list"></i>
                </button>

                <div class="admin-page-heading">
                    <h1>@yield('page-title', 'Dashboard')</h1>

                    <p>
                        @yield('page-subtitle', 'Panel de administración de UniLearning')
                    </p>
                </div>

            </div>

            <div class="admin-topbar-right">

                <a href="#" class="admin-notification" title="Notificaciones">
                    <i class="bi bi-bell"></i>
                </a>

                <div class="admin-profile">

                    <div class="admin-avatar">
                        {{ mb_strtoupper(
                            mb_substr(auth()->user()->primer_nombre ?? 'A', 0, 1) .
                            mb_substr(auth()->user()->primer_apellido ?? 'D', 0, 1)
                        ) }}
                    </div>

                    <div class="admin-profile-information">
                        <div class="admin-profile-name">
                            {{ collect([
                                auth()->user()->primer_nombre,
                                auth()->user()->segundo_nombre,
                                auth()->user()->primer_apellido,
                                auth()->user()->segundo_apellido
                            ])->filter()->implode(' ') }}
                        </div>

                        <div class="admin-profile-role">
                            {{ auth()->user()->rol?->nombre ?? 'Administrador' }}
                        </div>
                    </div>

                </div>

            </div>

        </header>

        {{-- ÁREA DE CONTENIDO --}}
        <section class="admin-content">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </section>

        {{-- FOOTER --}}
        <footer class="admin-footer">
            <strong>UniLearning &copy; {{ date('Y') }}</strong>
            <span>Todos los derechos reservados.</span>
        </footer>

    </main>

    {{-- JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const adminSidebar = document.getElementById('adminSidebar');
        const adminOverlay = document.getElementById('adminSidebarOverlay');
        const adminMenuToggle = document.getElementById('adminMenuToggle');

        function toggleAdminSidebar() {
            adminSidebar.classList.toggle('show');
            adminOverlay.classList.toggle('show');
        }

        function closeAdminSidebar() {
            adminSidebar.classList.remove('show');
            adminOverlay.classList.remove('show');
        }

        adminMenuToggle.addEventListener('click', toggleAdminSidebar);
        adminOverlay.addEventListener('click', closeAdminSidebar);

        document.querySelectorAll('.admin-sidebar .admin-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 991) {
                    closeAdminSidebar();
                }
            });
        });
    </script>

    @stack('scripts')

</body>
</html>