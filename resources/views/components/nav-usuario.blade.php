{{--
    Controles de sesión de la barra pública. Uso: <x-nav-usuario />
    Visitante  -> Iniciar sesión / Registrarme
    Logueado   -> Mis cursos · carrito · nombre de usuario · cerrar sesión
--}}
@once
<style>
    .ul-nav-user {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ul-nav-courses {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 10px;
        background: #143D60;
        color: #fff;
        font-size: .88rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .ul-nav-courses:hover { background: #27667B; color: #fff; }

    .ul-nav-icon {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid #dfe5ea;
        border-radius: 10px;
        background: #fff;
        color: #143D60;
        font-size: 1.1rem;
        text-decoration: none;
        cursor: pointer;
        padding: 0;
    }

    .ul-nav-icon:hover { background: #f1f5f8; color: #27667B; }

    .ul-nav-courses:focus-visible,
    .ul-nav-icon:focus-visible {
        outline: 3px solid #A0C878;
        outline-offset: 2px;
    }

    .ul-nav-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 20px;
        height: 20px;
        padding: 0 5px;
        border-radius: 99px;
        background: #A0C878;
        color: #143D60;
        font-size: .72rem;
        font-weight: 800;
        line-height: 20px;
        text-align: center;
    }

    .ul-nav-person {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 0 4px;
        color: #143D60;
        font-size: .88rem;
        font-weight: 700;
    }

    .ul-nav-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #DDEB9D;
        color: #143D60;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .8rem;
        font-weight: 800;
        overflow: hidden;
        flex-shrink: 0;
    }

    .ul-nav-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .ul-nav-name {
        max-width: 160px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    @media (max-width: 575.98px) {
        .ul-nav-courses span { display: none; }
        .ul-nav-courses { padding: 0; width: 40px; height: 40px; justify-content: center; }
        .ul-nav-name { display: none; }
    }
</style>
@endonce

@guest
    <div class="ul-nav-user">
        <a href="{{ route('login') }}" class="btn btn-unilearning-outline">Iniciar sesión</a>
        <a href="{{ route('register') }}" class="btn btn-unilearning">Registrarme</a>
    </div>
@endguest

@auth
    @php
        $usuario = auth()->user();
        $iniciales = mb_strtoupper(mb_substr($usuario->primer_nombre, 0, 1) . mb_substr($usuario->primer_apellido, 0, 1));
    @endphp

    <div class="ul-nav-user">

        <a href="{{ route('student.dashboard') }}" class="ul-nav-courses" title="Ir a mi panel de estudiante">
            <i class="bi bi-journal-bookmark-fill"></i>
            <span>Mis cursos</span>
        </a>

        <a href="{{ route('carrito.index') }}" class="ul-nav-icon"
           title="Mi carrito" aria-label="Mi carrito, {{ $cantidadCarrito }} {{ $cantidadCarrito === 1 ? 'curso' : 'cursos' }}">
            <i class="bi bi-cart3"></i>
            @if ($cantidadCarrito > 0)
                <span class="ul-nav-badge">{{ $cantidadCarrito }}</span>
            @endif
        </a>

        <span class="ul-nav-person" title="{{ $usuario->nombre_completo }}">
            <span class="ul-nav-avatar">
                @if ($usuario->fotografia)
                    <img src="{{ asset('storage/' . $usuario->fotografia) }}" alt="">
                @else
                    {{ $iniciales }}
                @endif
            </span>
            <span class="ul-nav-name">{{ $usuario->nombre_completo }}</span>
        </span>

        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="ul-nav-icon" title="Cerrar sesión" aria-label="Cerrar sesión">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>

    </div>
@endauth
