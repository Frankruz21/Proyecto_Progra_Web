{{-- resources/views/components/testimonio-estudiante.blade.php --}}
@props([
    'nombre' => 'Estudiante',
    'correo' => null,
    'fecha' => null,
    'texto' => '',
    'foto' => null,
    'calificacion' => 5,
    'aprobado' => false,
    'puedeEditar' => false,
    'rutaGuardar' => '#',
    'rutaActualizar' => '#',
    'rutaEliminar' => '#',
    'testimonioId' => null,
    'modoFormulario' => false,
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

    $estrellas = $calificacion !== null ? max(0, min(5, (int) $calificacion)) : 0;
    $estrellasForm = $estrellas > 0 ? $estrellas : 5;
    $uid = $testimonioId ?? uniqid('testimonio_');
@endphp

@if ($modoFormulario)

    {{-- Formulario  para crear testimonio --}}
    <div data-testimonio-form-card
         class="rounded-[28px] bg-[#f5f7fb] border border-slate-200 p-6 space-y-4"
         style="box-shadow: 0 8px 30px rgba(15, 61, 94, 0.06);">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                @if ($fotoUrl)
                    <img src="{{ $fotoUrl }}" alt="{{ $nombre }}" loading="lazy"
                         class="rounded-full object-cover shrink-0" style="width:46px;height:46px;">
                @else
                    <span class="rounded-full inline-flex items-center justify-center font-bold shrink-0 text-sm"
                          style="width:46px;height:46px;background:#EEF3F7;color:#173e63;">
                        {{ $iniciales }}
                    </span>
                @endif
                <div class="min-w-0">
                    <h4 class="text-sm font-bold text-[#0f2b3c] truncate">Agregar comentario</h4>
                    <p class="text-xs text-slate-400 truncate">{{ $nombre }}</p>
                </div>
            </div>

            {{-- Selector interactivo de estrellas --}}
            <div class="flex items-center gap-2" data-rating-picker>
                <span class="text-xs font-medium text-slate-500">Calificación:</span>
                <input type="hidden" name="calificacion" value="{{ $estrellasForm }}" data-rating-input>
                <div class="flex items-center gap-1" role="radiogroup" aria-label="Calificación de 1 a 5 estrellas">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button"
                                data-rating-star="{{ $i }}"
                                aria-label="{{ $i }} {{ $i === 1 ? 'estrella' : 'estrellas' }}"
                                class="text-lg transition-transform hover:scale-110 {{ $i <= $estrellasForm ? 'text-amber-400' : 'text-slate-300' }}"
                                style="background:none;border:none;padding:0;cursor:pointer;line-height:1;">
                            <i class="bi {{ $i <= $estrellasForm ? 'bi-star-fill' : 'bi-star' }}"></i>
                        </button>
                    @endfor
                </div>
                <span class="text-xs font-bold text-[#0f2b3c] ml-1" data-rating-label>{{ $estrellasForm }}/5</span>
            </div>
        </div>

        <form action="{{ $rutaGuardar }}" method="POST" data-form-crear-testimonio class="space-y-3">
            @csrf
            <input type="hidden" name="calificacion" value="{{ $estrellasForm }}" data-rating-input>

            <textarea name="texto"
                      rows="3"
                      required
                      placeholder="Escribe aquí tu comentario o experiencia sobre este curso..."
                      class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#173e63] transition">{{ $texto }}</textarea>

            <div class="flex items-center justify-between gap-3">
                <span class="text-[11px] text-slate-400">Selecciona de 1 a 5 estrellas antes de publicar.</span>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold text-[#0f2b3c] bg-[#a3d977] hover:bg-[#8fc45f] transition shadow-sm"
                        style="border:none;cursor:pointer;">
                    <i class="bi bi-send-fill"></i>
                    <span>Publicar testimonio</span>
                </button>
            </div>
        </form>
    </div>
@else

    {{-- Tarjeta de testimonio con edición y borrado --}}
    <div data-testimonio-card
         data-testimonio-id="{{ $uid }}"
         class="rounded-[28px] bg-white border border-slate-100 overflow-hidden"
         style="box-shadow: 0 8px 30px rgba(15, 61, 94, 0.08);">

        <div class="p-6">
            {{-- Cabecera --}}
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    @if ($fotoUrl)
                        <img src="{{ $fotoUrl }}" alt="{{ $nombre }}" loading="lazy"
                             class="rounded-full object-cover shrink-0" style="width:56px;height:56px;">
                    @else
                        <span class="rounded-full inline-flex items-center justify-center font-bold shrink-0"
                              style="width:56px;height:56px;background:#EEF3F7;color:#173e63;">
                            {{ $iniciales }}
                        </span>
                    @endif

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="text-lg font-semibold text-slate-900 truncate">{{ $nombre }}</span>
                            @if ($fechaTexto)
                                <span class="text-sm text-slate-400">{{ $fechaTexto }}</span>
                            @endif
                            @if (! $aprobado && $puedeEditar)
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Pendiente de aprobación
                                </span>
                            @endif
                        </div>
                        @if ($correo)
                            <div class="text-sm text-slate-400 truncate">{{ $correo }}</div>
                        @endif
                    </div>
                </div>

                {{-- editar y borrar --}}
                @if ($puedeEditar)
                    <div class="flex items-center gap-3 shrink-0">
                        <button type="button"
                                class="btn-editar-testimonio text-[#173e63] hover:text-[#0f2b3c] text-lg transition-colors"
                                data-target-edit="edit-testimonio-{{ $uid }}"
                                title="Editar testimonio"
                                aria-label="Editar testimonio"
                                style="background:none;border:none;padding:0;cursor:pointer;line-height:1;">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <form action="{{ $rutaEliminar }}"
                              method="POST"
                              data-url="{{ $rutaEliminar }}"
                              data-form-eliminar-testimonio
                              class="inline m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn-eliminar-testimonio-est text-red-400 hover:text-red-600 text-lg transition-colors"
                                    title="Eliminar testimonio"
                                    aria-label="Eliminar testimonio"
                                    style="background:none;border:none;padding:0;cursor:pointer;line-height:1;">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            {{--  estrellas y texto --}}
            <div data-testimonio-view>
                @if ($estrellas > 0)
                    <div class="mt-4 flex items-center gap-0.5 text-amber-400" aria-label="{{ $estrellas }} de 5">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $estrellas ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                @endif

                <p class="{{ $estrellas > 0 ? 'mt-3' : 'mt-5' }} mb-0 text-[15px] leading-relaxed text-slate-700" data-testimonio-texto>
                    {{ $texto }}
                </p>
            </div>

            {{--edicion inline con estrellas --}}
            @if ($puedeEditar)
                <div id="edit-testimonio-{{ $uid }}" data-testimonio-edit class="hidden mt-4 pt-4 border-t border-slate-100">
                    <form action="{{ $rutaActualizar }}"
                          method="POST"
                          data-url="{{ $rutaActualizar }}"
                          data-form-editar-testimonio
                          class="space-y-3">
                        @csrf
                        @method('PATCH')

                        <div class="flex items-center gap-2" data-rating-picker>
                            <span class="text-xs font-medium text-slate-500">Calificación:</span>
                            <input type="hidden" name="calificacion" value="{{ $estrellasForm }}" data-rating-input>
                            <div class="flex items-center gap-1" role="radiogroup" aria-label="Editar calificación">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button"
                                            data-rating-star="{{ $i }}"
                                            aria-label="{{ $i }} {{ $i === 1 ? 'estrella' : 'estrellas' }}"
                                            class="text-base transition-transform hover:scale-110 {{ $i <= $estrellasForm ? 'text-amber-400' : 'text-slate-300' }}"
                                            style="background:none;border:none;padding:0;cursor:pointer;line-height:1;">
                                        <i class="bi {{ $i <= $estrellasForm ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    </button>
                                @endfor
                            </div>
                            <span class="text-xs font-bold text-[#0f2b3c] ml-1" data-rating-label>{{ $estrellasForm }}/5</span>
                        </div>

                        <textarea name="texto"
                                  rows="3"
                                  required
                                  class="w-full rounded-2xl border border-slate-200 bg-[#f5f7fb] px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#173e63] transition">{{ $texto }}</textarea>

                        <div class="flex items-center justify-end gap-2">
                            <button type="button"
                                    data-cancel-edit="edit-testimonio-{{ $uid }}"
                                    class="px-4 py-1.5 rounded-full text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition"
                                    style="border:none;cursor:pointer;">
                                Cancelar
                            </button>
                            <button type="submit"
                                    class="px-4 py-1.5 rounded-full text-xs font-bold text-[#0f2b3c] bg-[#a3d977] hover:bg-[#8fc45f] transition"
                                    style="border:none;cursor:pointer;">
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endif