{{-- Insignia de estado. Uso: @include('manager.facturacion._estado', ['estado' => $pago->estado]) --}}
@php
    $estados = [
        'pendiente' => ['warning', 'Pendiente'],
        'aprobado'  => ['success', 'Aprobado'],
        'rechazado' => ['danger', 'Rechazado'],
        'emitida'   => ['success', 'Emitida'],
        'anulada'   => ['secondary', 'Anulada'],
        'vigente'   => ['success', 'Vigente'],
        'inactivo'  => ['secondary', 'Inactivo'],
        'vencido'   => ['danger', 'Vencido'],
        'agotado'   => ['danger', 'Agotado'],
    ];
    [$color, $texto] = $estados[$estado] ?? ['secondary', ucfirst((string) $estado)];
@endphp
<span class="badge rounded-pill bg-{{ $color }}-subtle text-{{ $color }}-emphasis border border-{{ $color }}-subtle fw-semibold">{{ $texto }}</span>
