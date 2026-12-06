@extends('layouts.public')

@section('title', 'Confirmación de compra | UniLearning')

@section('content')

@php
    $aprobado = ($pago->estado ?? null) === 'aprobado';
    $metodos = ['tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia bancaria', 'paypal' => 'PayPal'];
@endphp

<style>
    .confirmation-page {
        background: #f5f8fc;
        min-height: 85vh;
        padding: 55px 15px;
    }

    .confirmation-container {
        max-width: 850px;
        margin: auto;
    }

    .success-icon {
        width: 95px;
        height: 95px;
        background: #e5f7ed;
        color: #15965b;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        margin: 0 auto 20px;
    }

    .confirmation-title {
        color: #123e60;
        font-weight: 800;
    }

    .confirmation-card {
        background: white;
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(18, 62, 96, 0.08);
        border: 1px solid #e8eef5;
    }

    .order-info {
        background: #f1f6fb;
        border-radius: 12px;
        padding: 18px;
    }

    .section-title {
        color: #123e60;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .course-item {
        padding: 15px;
        border: 1px solid #e8eef5;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .total-box {
        background: #f1f6fb;
        padding: 20px;
        border-radius: 12px;
    }

    .total-final {
        color: #15965b;
        font-size: 23px;
        font-weight: 800;
    }

    .btn-aula {
        background: #123e60;
        color: white;
        border: none;
        padding: 13px;
        border-radius: 9px;
        font-weight: 600;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-aula:hover {
        background: #0b2d47;
        color: white;
    }

    .btn-factura {
        border: 1px solid #15965b;
        color: #15965b;
        padding: 12px;
        border-radius: 9px;
        font-weight: 600;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-factura:hover {
        background: #e5f7ed;
        color: #117b4b;
    }

    .btn-inicio {
        border: 1px solid #cbd5e1;
        color: #526579;
        padding: 12px;
        border-radius: 9px;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-inicio:hover {
        background: #f1f5f9;
        color: #123e60;
    }

    @media (max-width: 576px) {
        .confirmation-card {
            padding: 22px 17px;
        }
    }
</style>

<div class="confirmation-page">

    <div class="confirmation-container">

        <div class="text-center mb-4">
            <div class="success-icon">
                ✓
            </div>

            @if ($aprobado)
                <h2 class="confirmation-title" style="font-size: 26px; color: #198754;">
                    ¡Compra realizada con éxito!
                </h2>

                <p class="text-muted">
                    ¡Felicidades! Tu proceso de compra ha finalizado.
                    Tu aprendizaje comienza ahora.
                </p>
            @else
                <h2 class="confirmation-title" style="font-size: 26px; color: #198754;">
                    ¡Recibimos tu orden!
                </h2>

                <p class="text-muted">
                    Tu pago está pendiente de confirmación. Cuando sea aprobado
                    se habilitarán tus cursos y se emitirá tu factura.
                </p>
            @endif
        </div>

        <div class="confirmation-card">

            <div class="order-info mb-4">
                <div class="row">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <small class="text-muted">Número de orden</small>
                        <div class="fw-bold text-dark">
                            {{ $orden->numero }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Fecha de compra</small>
                        <div class="fw-bold text-dark">
                            {{ ($orden->fecha ?? $orden->created_at)->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>

                @if ($pago)
                    <div class="row mt-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <small class="text-muted">Método de pago</small>
                            <div class="fw-bold text-dark">
                                {{ $metodos[$pago->metodo] ?? ucfirst($pago->metodo) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Referencia</small>
                            <div class="fw-bold text-dark">{{ $pago->referencia ?: '—' }}</div>
                        </div>
                    </div>
                @endif
            </div>

            <h3 class="section-title" style="font-size: 26px;">Cursos adquiridos</h3>

            @forelse ($orden->detalles as $detalle)
                <div class="course-item d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold text-dark">
                            {{ $detalle->curso->titulo ?? 'Curso' }}
                        </div>
                        <small class="text-muted">
                            Matrícula del curso
                        </small>
                    </div>

                    <strong class="text-dark">
                        L {{ number_format($detalle->precio, 2) }}
                    </strong>
                </div>
            @empty
                <div class="course-item text-center text-muted">
                    Esta orden no tiene cursos.
                </div>
            @endforelse

            <hr class="my-4">

            <h3 class="section-title" style="font-size: 26px;">Resumen de pago</h3>

            <div class="total-box">

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-semibold">
                        L {{ number_format($orden->subtotal, 2) }}
                    </span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Descuento</span>
                    <span class="fw-semibold">
                        L {{ number_format($orden->descuento, 2) }}
                    </span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">ISV (15%)</span>
                    <span class="fw-semibold">
                        L {{ number_format($orden->isv_15, 2) }}
                    </span>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">{{ $aprobado ? 'Total pagado' : 'Total a pagar' }}</span>
                    <span class="total-final">
                        L {{ number_format($orden->total, 2) }}
                    </span>
                </div>

            </div>

            <div class="text-center my-4">
                @if ($aprobado)
                    <h5 class="confirmation-title">
                        ¡Tu aprendizaje comienza ahora!
                    </h5>

                    <p class="text-muted mb-0">
                        Accede al Aula Virtual para continuar con tus cursos.
                    </p>
                @else
                    <p class="text-muted mb-0">
                        Te avisaremos al correo {{ $orden->fiscal_correo }} cuando tu pago sea confirmado.
                    </p>
                @endif
            </div>

            <div class="d-grid gap-3">

                <a href="{{ $aulaVirtualUrl }}"
                   class="btn-aula">
                    Ir al Aula Virtual →
                </a>

                @if ($facturaUrl)
                    <a href="{{ $facturaUrl }}" class="btn-factura">
                        Descargar factura SAR
                    </a>
                @else
                    <button type="button" class="btn-factura" disabled style="opacity: .6;">
                        Factura SAR pendiente de generación
                    </button>
                @endif

                <a href="{{ url('/') }}" class="btn-inicio">
                    Volver al inicio
                </a>

            </div>

        </div>

        <p class="text-center text-muted mt-4 small">
            Gracias por confiar en UniLearning.
        </p>

    </div>

</div>

@endsection
