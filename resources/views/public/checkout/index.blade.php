@extends('layouts.public')

@section('title', 'Finalizar compra | UniLearning')

@section('description', 'Completa tus datos fiscales y selecciona tu método de pago.')

@section('content')

@php
    // Totales calculados por CarritoService::resumen() a partir del carrito del usuario.
    $subtotal = $resumen['subtotal'];
    $descuento = $resumen['descuento'];
    $gravado = $resumen['gravado_15'];
    $isv = $resumen['isv_15'];
    $total = $resumen['total'];
@endphp

<section class="py-5" style="background:#F5F7FA; min-height:75vh;">
    <div class="container">

        {{-- Encabezado --}}
        <div class="mb-4">
            <span class="text-uppercase fw-bold small"
                  style="color:#27667B; letter-spacing:2px;">
                FINALIZAR COMPRA
            </span>

            <h1 class="fw-bold mt-2" style="color:#143D60;">
                Completa tu inscripción
            </h1>

            <p class="text-secondary">
                Estás a un paso de comenzar a aprender.
            </p>
        </div>

        {{-- Progreso --}}
        <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle d-flex align-items-center justify-content-center text-white"
                      style="width:32px;height:32px;background:#A0C878;">
                    <i class="bi bi-check"></i>
                </span>
                <span class="text-secondary">Carrito</span>
            </div>

            <div class="flex-grow-1" style="height:2px;background:#143D60;"></div>

            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle d-flex align-items-center justify-content-center text-white"
                      style="width:32px;height:32px;background:#143D60;">2</span>
                <strong style="color:#143D60;">Pago</strong>
            </div>

            <div class="flex-grow-1" style="height:2px;background:#DDE3EA;"></div>

            <div class="d-flex align-items-center gap-2 text-secondary">
                <span class="rounded-circle d-flex align-items-center justify-content-center"
                      style="width:32px;height:32px;background:#E9EDF2;">3</span>
                <span>Confirmación</span>
            </div>
        </div>

        <div class="row g-4">

            {{-- Formulario --}}
            <div class="col-lg-8">

                <form action="#" method="POST">
                    @csrf

                    {{-- Datos fiscales --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">

                            <div class="d-flex align-items-center gap-2 mb-4">
                                <i class="bi bi-person-vcard fs-3"
                                   style="color:#27667B;"></i>
                                <div>
                                    <h5 class="fw-bold mb-0" style="color:#143D60;">
                                        Datos fiscales
                                    </h5>
                                    <small class="text-secondary">
                                        Información para tu factura SAR.
                                    </small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nombre o razón social
                                </label>
                                <input type="text" name="nombre_razon_social"
                                       class="form-control"
                                       placeholder="Ingresa tu nombre completo">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    RTN
                                </label>
                                <input type="text" name="rtn"
                                       class="form-control"
                                       placeholder="Ingresa tu RTN">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Dirección fiscal
                                </label>
                                <textarea name="direccion" class="form-control"
                                          rows="2"
                                          placeholder="Ingresa tu dirección fiscal"></textarea>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Correo electrónico
                                    </label>
                                    <input type="email" name="correo"
                                           class="form-control"
                                           placeholder="correo@ejemplo.com">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Teléfono
                                    </label>
                                    <input type="tel" name="telefono"
                                           class="form-control"
                                           placeholder="9999-9999">
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Método de pago --}}
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">

                            <div class="d-flex align-items-center gap-2 mb-4">
                                <i class="bi bi-credit-card fs-3"
                                   style="color:#27667B;"></i>
                                <div>
                                    <h5 class="fw-bold mb-0" style="color:#143D60;">
                                        Método de pago
                                    </h5>
                                    <small class="text-secondary">
                                        Selecciona cómo deseas realizar tu pago.
                                    </small>
                                </div>
                            </div>

                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="border rounded-3 p-3 w-100 h-100">
                                        <input type="radio" name="metodo"
                                               value="tarjeta" checked>
                                        <div class="text-center mt-2">
                                            <i class="bi bi-credit-card-2-front fs-2"
                                               style="color:#27667B;"></i>
                                            <div class="fw-semibold mt-2">
                                                Tarjeta
                                            </div>
                                            <small class="text-secondary">
                                                Crédito o débito
                                            </small>
                                        </div>
                                    </label>
                                </div>

                                <div class="col-md-4">
                                    <label class="border rounded-3 p-3 w-100 h-100">
                                        <input type="radio" name="metodo"
                                               value="transferencia">
                                        <div class="text-center mt-2">
                                            <i class="bi bi-bank fs-2"
                                               style="color:#27667B;"></i>
                                            <div class="fw-semibold mt-2">
                                                Transferencia
                                            </div>
                                            <small class="text-secondary">
                                                Pago bancario
                                            </small>
                                        </div>
                                    </label>
                                </div>

                                <div class="col-md-4">
                                    <label class="border rounded-3 p-3 w-100 h-100">
                                        <input type="radio" name="metodo"
                                               value="paypal">
                                        <div class="text-center mt-2">
                                            <i class="bi bi-paypal fs-2"
                                               style="color:#27667B;"></i>
                                            <div class="fw-semibold mt-2">
                                                PayPal
                                            </div>
                                            <small class="text-secondary">
                                                Pago electrónico
                                            </small>
                                        </div>
                                    </label>
                                </div>

                            </div>

                            <div class="alert mt-4 mb-0"
                                 style="background:#EAF2F6;color:#27667B;">
                                <i class="bi bi-info-circle me-2"></i>
                                No ingreses datos reales de tarjetas.
                            </div>

                        </div>
                    </div>

                </form>

            </div>

            {{-- Resumen --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4" style="color:#143D60;">
                            Resumen de compra
                        </h5>

                        @foreach ($items as $item)
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <span class="small" style="color:#143D60;">{{ $item->curso->titulo }}</span>
                                <span class="small fw-semibold text-nowrap">L {{ number_format($item->precio_unitario, 2) }}</span>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between mt-3 mb-3 pt-3 border-top">
                            <span class="text-secondary">
                                Subtotal ({{ $resumen['cantidad'] }} {{ $resumen['cantidad'] === 1 ? 'curso' : 'cursos' }})
                            </span>
                            <strong>L {{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Descuento</span>
                            <strong class="text-success">
                                - L {{ number_format($descuento, 2) }}
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Importe gravado (15%)</span>
                            <strong>L {{ number_format($gravado, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">ISV (15%)</span>
                            <strong>L {{ number_format($isv, 2) }}</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <strong class="fs-5" style="color:#143D60;">
                                Total
                            </strong>
                            <strong class="fs-4" style="color:#27667B;">
                                L {{ number_format($total, 2) }}
                            </strong>
                        </div>

                        <button type="button"
                                class="btn btn-unilearning w-100 py-3">
                            Confirmar compra
                            <i class="bi bi-arrow-right ms-2"></i>
                        </button>

                        <a href="{{ route('carrito.index') }}"
                           class="btn btn-unilearning-outline w-100 mt-2">
                            <i class="bi bi-arrow-left me-2"></i>
                            Volver al carrito
                        </a>

                        <div class="text-center mt-3">
                            <small class="text-secondary">
                                <i class="bi bi-shield-check me-1"></i>
                                Tus datos están protegidos.
                            </small>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
