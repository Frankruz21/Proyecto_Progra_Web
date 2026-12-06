@extends('layouts.public')

@section('title', 'Mi carrito | UniLearning')

@section('description', 'Revisa tus cursos seleccionados y continúa con tu compra.')

@section('content')

<section class="py-5" style="background-color: #F5F7FA; min-height: 75vh;">
    <div class="container">

        <div class="mb-4">
            <span class="text-uppercase fw-bold small"
                  style="color: #27667B; letter-spacing: 2px;">
                MI APRENDIZAJE
            </span>

            <h1 class="fw-bold mt-2" style="color: #143D60;">
                Mi carrito de compras
            </h1>

            <p class="text-secondary mb-0">
                Revisa tus cursos y prepárate para comenzar a aprender.
            </p>
        </div>

        @if ($quitados->isNotEmpty())
            <div class="alert alert-warning d-flex align-items-start gap-2 rounded-3" role="alert">
                <i class="bi bi-info-circle-fill mt-1"></i>
                <div>
                    Quitamos de tu carrito
                    {{ $quitados->count() === 1 ? 'un curso que ya tienes' : 'cursos que ya tienes' }}:
                    <strong>{{ $quitados->implode(', ') }}</strong>.
                    Los encuentras en <a href="{{ route('student.cursos') }}" class="alert-link">Mis cursos</a>.
                </div>
            </div>
        @endif

        {{-- Progreso de compra --}}
        <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle d-flex align-items-center justify-content-center text-white"
                      style="width:32px;height:32px;background:#143D60;">1</span>
                <strong style="color:#143D60;">Carrito</strong>
            </div>

            <div class="flex-grow-1" style="height:2px;background:#DDE3EA;"></div>

            <div class="d-flex align-items-center gap-2 text-secondary">
                <span class="rounded-circle d-flex align-items-center justify-content-center"
                      style="width:32px;height:32px;background:#E9EDF2;">2</span>
                <span>Pago</span>
            </div>

            <div class="flex-grow-1" style="height:2px;background:#DDE3EA;"></div>

            <div class="d-flex align-items-center gap-2 text-secondary">
                <span class="rounded-circle d-flex align-items-center justify-content-center"
                      style="width:32px;height:32px;background:#E9EDF2;">3</span>
                <span>Confirmación</span>
            </div>
        </div>

        <div class="row g-4">

            {{-- Cursos del carrito --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0" style="color:#143D60;">
                                <i class="bi bi-bag-check me-2"></i>
                                Cursos seleccionados
                            </h5>

                            <div class="d-flex align-items-center gap-3">
                                @if ($items->isNotEmpty())
                                    <form method="POST" action="{{ route('carrito.vaciar') }}"
                                          onsubmit="return confirm('¿Quitar todos los cursos del carrito?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link btn-sm text-secondary text-decoration-none p-0">
                                            Vaciar carrito
                                        </button>
                                    </form>
                                @endif

                                <span class="badge rounded-pill px-3 py-2"
                                      style="background:#E5F1F3;color:#27667B;">
                                    {{ $items->count() }} {{ $items->count() === 1 ? 'curso' : 'cursos' }}
                                </span>
                            </div>
                        </div>

                        @forelse ($items as $item)
                            @if ($item->curso)
                                <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 py-3 border-bottom">

                                    <div class="rounded-3 overflow-hidden d-flex align-items-center justify-content-center"
                                         style="width:85px;height:85px;min-width:85px;background:#EAF2F6;">

                                        @if ($item->curso->portada)
                                            <img src="{{ asset('storage/' . $item->curso->portada) }}"
                                                 alt="{{ $item->curso->titulo }}"
                                                 style="width:100%;height:100%;object-fit:cover;">
                                        @else
                                            <i class="bi bi-play-btn fs-1"
                                               style="color:#27667B;"></i>
                                        @endif
                                    </div>

                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1" style="color:#143D60;">
                                            {{ $item->curso->titulo }}
                                        </h6>

                                        <p class="small text-secondary mb-1">
                                            {{ $item->curso->descripcion_corta }}
                                        </p>

                                        <small class="text-secondary">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $item->curso->duracion_horas }} horas
                                        </small>
                                    </div>

                                    <div class="text-md-end">
                                        <strong class="d-block fs-5" style="color:#143D60;">
                                            L {{ number_format($item->precio_unitario, 2) }}
                                        </strong>

                                        <form method="POST" action="{{ route('carrito.quitar', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0">
                                                <i class="bi bi-trash me-1"></i>Quitar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-cart3 display-3"
                                   style="color:#A0C878;"></i>

                                <h5 class="fw-bold mt-3" style="color:#143D60;">
                                    Tu carrito está vacío
                                </h5>

                                <p class="text-secondary">
                                    Todavía no has agregado cursos. Explora nuestro catálogo
                                    y encuentra el curso ideal para ti.
                                </p>

                                <a href="{{ route('catalogo.index') }}" class="btn btn-unilearning mt-2">
                                    Explorar cursos
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                            </div>
                        @endforelse

                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('catalogo.index') }}" class="btn btn-unilearning-outline">
                        <i class="bi bi-arrow-left me-2"></i>
                        Seguir explorando cursos
                    </a>
                </div>
            </div>

            {{-- Resumen --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4" style="color:#143D60;">
                            Resumen de compra
                        </h5>

                        {{-- Cupón: conectaremos su validación después --}}
                        @if ($cupon)
                            <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2"
                                style="background:#EDF5E5;">
                                <div>
                                    <small class="text-secondary d-block">Cupón aplicado</small>
                                    <strong style="color:#143D60;">{{ $cupon->codigo }}</strong>
                                </div>
                                <form method="POST" action="{{ route('carrito.cupon.quitar') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0">
                                        Quitar
                                    </button>
                                </form>
                            </div>
                        @else
                            <form method="POST" action="{{ route('carrito.cupon.aplicar') }}">
                                @csrf
                                <label class="form-label fw-semibold">¿Tienes un cupón de descuento?</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="codigo" class="form-control"
                                        placeholder="Ingresa tu cupón" maxlength="50" required>
                                    <button type="submit" class="btn btn-unilearning">Aplicar</button>
                                </div>
                            </form>
                        @endif

                        @if ($avisoCupon && $avisoCupon !== session('error'))
                            <small class="text-danger d-block">{{ $avisoCupon }}</small>
                        @endif

                        @if (session('error'))
                            <small class="text-danger d-block">
                                {{ session('error') }}
                            </small>
                        @endif

                        @if (session('success'))
                            <small class="text-success d-block">
                                {{ session('success') }}
                            </small>
                        @endif

                        @if (session('info'))
                            <small class="text-secondary d-block">
                                {{ session('info') }}
                            </small>
                        @endif

                        <hr class="my-4">

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">
                                Subtotal ({{ $items->count() }} {{ $items->count() === 1 ? 'curso' : 'cursos' }})
                            </span>
                            <span class="fw-semibold">
                                L {{ number_format($subtotal, 2) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Descuento</span>
                            <span class="fw-semibold text-success">
                                - L {{ number_format($descuento, 2) }}
                            </span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <strong class="fs-5" style="color:#143D60;">Total</strong>
                            <strong class="fs-4" style="color:#27667B;">
                                L {{ number_format($total, 2) }}
                            </strong>
                        </div>

                        @if ($items->isEmpty())
                            <button type="button" class="btn btn-unilearning w-100 py-3" disabled>
                                Continuar al pago
                                <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        @else
                            <a href="{{ route('carrito.continuar') }}" class="btn btn-unilearning w-100 py-3">
                                Continuar al pago
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        @endif

                        <div class="text-center mt-3">
                            <small class="text-secondary">
                                <i class="bi bi-shield-check me-1"></i>
                                Compra segura en UniLearning
                            </small>
                        </div>

                    </div>
                </div>

                <div class="mt-3 p-3 rounded-3" style="background:#EAF2F6;">
                    <div class="d-flex gap-2">
                        <i class="bi bi-lightbulb fs-4" style="color:#27667B;"></i>
                        <div>
                            <strong style="color:#143D60;">¡Invierte en tu futuro!</strong>
                            <p class="small text-secondary mb-0 mt-1">
                                Al completar tu compra tendrás acceso a tus cursos
                                en el Aula Virtual.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
