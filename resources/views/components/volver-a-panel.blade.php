{{--
    Botón flotante para que un Instructor o un Administrador vuelva a SU panel
    cuando está navegando la vista de estudiante. Uso: <x-volver-a-panel />

    El destino sale de User::rutaInicio(), que ya separa los dos mundos:
      Instructor    -> rutas admin.*   (admin.cursos.instructor)
      Administrador -> rutas manager.* (manager.dashboard)
    Los estudiantes no ven el botón.
--}}
@auth
    @php
        $usuarioPanel = auth()->user();

        $panel = match ($usuarioPanel->rol?->nombre) {
            'Instructor' => ['texto' => 'Volver a mi panel de instructor', 'icono' => 'bi-easel2-fill'],
            'Administrador' => ['texto' => 'Volver al panel de administración', 'icono' => 'bi-speedometer2'],
            default => null,
        };
    @endphp

    @if ($panel)
        @once
        <style>
            .ul-volver-panel {
                position: fixed;
                right: 20px;
                bottom: 20px;
                bottom: max(20px, env(safe-area-inset-bottom));
                z-index: 1030; /* por debajo del menú móvil (1040/1050) y de los modales (1055) */
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 12px 20px;
                border-radius: 999px;
                background: #143D60;
                color: #fff;
                font-size: .9rem;
                font-weight: 700;
                text-decoration: none;
                box-shadow: 0 8px 22px rgba(20, 61, 96, .3);
            }

            .ul-volver-panel:hover { background: #27667B; color: #fff; }

            .ul-volver-panel:focus-visible {
                outline: 3px solid #A0C878;
                outline-offset: 3px;
            }

            .ul-volver-panel i { font-size: 1.1rem; }

            @media (max-width: 575.98px) {
                /* En pantallas pequeñas queda solo el icono para no tapar el contenido */
                .ul-volver-panel { padding: 0; width: 52px; height: 52px; justify-content: center; }
                .ul-volver-panel__texto { display: none; }
            }

            @media print { .ul-volver-panel { display: none; } }
        </style>
        @endonce

        <a href="{{ $usuarioPanel->rutaInicio() }}"
           class="ul-volver-panel"
           title="{{ $panel['texto'] }}"
           aria-label="{{ $panel['texto'] }}">
            <i class="bi {{ $panel['icono'] }}"></i>
            <span class="ul-volver-panel__texto">{{ $panel['texto'] }}</span>
        </a>
    @endif
@endauth
