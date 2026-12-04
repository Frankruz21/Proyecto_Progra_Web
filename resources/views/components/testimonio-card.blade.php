{{-- resources/views/components/testimonio-card.blade.php --}}
@props([
    'nombre' => 'Estudiante',
    'correo' => null,
    'fecha' => null,
    'texto' => '',
    'foto' => null,
    'calificacion' => null,
    'aprobado' => false,
    'rutaAprobar' => null,
    'rutaEliminar' => null,
    'mostrarRespuesta' => true,
])

@php
    $iniciales = collect(preg_split('/\s+/', trim($nombre)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->implode('');

    $fotoUrl = $foto
        ? (str_starts_with($foto, 'http') ? $foto : asset('storage/' . ltrim($foto, '/')))
        : null;

    $fechaTexto = $fecha
        ? ucfirst(\Carbon\Carbon::parse($fecha)->locale('es')->calendar())
        : null;

    $estrellas = $calificacion !== null ? max(0, min(5, (int) $calificacion)) : null;

    $reset = 'background:none;border:none;padding:0;cursor:pointer;line-height:1;';
@endphp

<div data-testimonio-card
     class="rounded-[28px] bg-white border border-slate-100 overflow-hidden"
     style="box-shadow: 0 8px 30px rgba(15, 61, 94, 0.08);">

    <div class="p-6">
        {{-- Cabecera --}}
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                @if($fotoUrl)
                    <img src="{{ $fotoUrl }}" alt="{{ $nombre }}" loading="lazy"
                         class="rounded-full object-cover shrink-0" style="width:56px;height:56px;">
                @else
                    <span class="rounded-full inline-flex items-center justify-center font-bold shrink-0"
                          style="width:56px;height:56px;background:#EEF3F7;color:#1E5673;">
                        {{ $iniciales }}
                    </span>
                @endif

                <div class="min-w-0">
                    <div class="flex flex-wrap items-baseline gap-x-3">
                        <span class="text-lg font-semibold text-slate-900 truncate">{{ $nombre }}</span>
                        @if($fechaTexto)
                            <span class="text-sm text-slate-400">{{ $fechaTexto }}</span>
                        @endif
                    </div>
                    @if($correo)
                        <div class="text-sm text-slate-400 truncate">{{ $correo }}</div>
                    @endif
                </div>
            </div>

            {{-- Aprobar y eliminar --}}
            <div class="flex items-center gap-4 shrink-0">
                <button type="button"
                        class="btn-aprobar-testimonio {{ $aprobado ? 'text-emerald-500' : 'text-slate-400 hover:text-[#0f3d5e]' }} text-xl transition-colors"
                        style="{{ $reset }}"
                        data-url="{{ $rutaAprobar }}"
                        title="{{ $aprobado ? 'Aprobado' : 'Aprobar testimonio' }}"
                        aria-label="{{ $aprobado ? 'Aprobado' : 'Aprobar testimonio' }}"
                        @disabled($aprobado)>
                    <i class="bi {{ $aprobado ? 'bi-send-check-fill' : 'bi-send' }}"></i>
                </button>

                <button type="button"
                        class="btn-eliminar-testimonio text-red-400 hover:text-red-600 text-xl transition-colors"
                        style="{{ $reset }}"
                        data-url="{{ $rutaEliminar }}"
                        title="Eliminar testimonio"
                        aria-label="Eliminar testimonio">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>
        </div>

        {{-- Calificación --}}
        @if($estrellas !== null)
            <div class="mt-4 flex items-center gap-0.5 text-amber-400" aria-label="{{ $estrellas }} de 5">
                @for($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= $estrellas ? 'bi-star-fill' : 'bi-star' }}"></i>
                @endfor
            </div>
        @endif

        {{-- Texto --}}
        <p class="{{ $estrellas !== null ? 'mt-3' : 'mt-5' }} mb-0 text-[15px] leading-relaxed text-slate-700">
            {{ $texto }}
        </p>
    </div>

    {{-- Pie: respuesta --}}
    @if($mostrarRespuesta)
        <div class="border-t border-slate-100 px-6 py-4 flex items-center justify-between gap-4">
            <input type="text" placeholder="Escribe aquí..."
                   class="flex-1 min-w-0 text-sm text-slate-600 placeholder-slate-400"
                   style="background:transparent;border:none;outline:none;box-shadow:none;">
        </div>
    @endif
</div>