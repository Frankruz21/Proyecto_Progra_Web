{{-- resources/views/components/modales/create-leccion-modal.blade.php --}}
@include('components.modales.modal-styles')

@php
    $esEdicion = isset($leccion);
    $action = $esEdicion ? route('admin.lecciones.update', $leccion->id) : route('admin.lecciones.store');
    $tituloModal = $esEdicion ? 'Editar Lección' : 'Crear Nueva Lección';
    $badgeTexto = $esEdicion ? 'EDITAR' : 'NUEVO';
    $icono = $esEdicion ? 'bi-pencil-square' : 'bi-plus-circle-fill';
@endphp

<div class="modal fade ui-curso-modal" id="modalCrearLeccion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ $action }}" method="POST">
                @csrf
                @if($esEdicion)
                    @method('PUT')
                @endif

                <!-- Header -->
                <div class="ui-modal-header d-flex align-items-start justify-content-between position-relative">
                    <div class="position-relative" style="z-index: 1;">
                        <span class="ui-code-badge mb-2">
                            <span>&lt;/&gt;</span>
                            <span>{{ $badgeTexto }}</span>
                        </span>
                        <h5 class="modal-title fw-bold fs-5 mb-0 text-white">
                            <i class="bi {{ $icono }} me-2"></i>{{ $tituloModal }}
                        </h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-relative" style="z-index: 1;" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4 bg-white">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label ui-label">Módulo / Curso</label>
                            <input type="text" id="modulo_nombre" class="form-control ui-field"
                                   style="background:#eef2f7; color:#475569;"
                                   readonly tabindex="-1" placeholder="Abre este formulario desde el botón de un módulo">
                            <input type="hidden" name="modulo_id" id="modulo_id_input"
                                   value="{{ old('modulo_id', $leccion->modulo_id ?? '') }}">
                            @error('modulo_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label ui-label">Título de la Lección</label>
                            <input type="text" name="titulo"
                                   class="form-control ui-field @error('titulo') is-invalid @enderror"
                                   value="{{ old('titulo', $leccion->titulo ?? '') }}" required>
                            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label ui-label">Tipo de Lección</label>
                            <select name="tipo"
                                    class="form-select ui-field @error('tipo') is-invalid @enderror" required>
                                @foreach(['video' => 'Video', 'lectura' => 'Lectura', 'examen' => 'Examen', 'taller' => 'Examen Final', 'codigo' => 'Código'] as $valor => $texto)
                                    <option value="{{ $valor }}" {{ old('tipo', $leccion->tipo ?? '') == $valor ? 'selected' : '' }}>{{ $texto }}</option>
                                @endforeach
                            </select>
                            @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label ui-label">Orden</label>
                            <input type="number" name="orden"
                                   class="form-control ui-field @error('orden') is-invalid @enderror"
                                   value="{{ old('orden', $leccion->orden ?? 1) }}" required min="1">
                            @error('orden') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label ui-label">URL del contenido (Opcional)</label>
                            <input type="url" name="url_contenido"
                                   class="form-control ui-field @error('url_contenido') is-invalid @enderror"
                                   value="{{ old('url_contenido', $leccion->url_contenido ?? '') }}">
                            @error('url_contenido') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label ui-label">Duración (min)</label>
                            <input type="number" name="duracion_min"
                                   class="form-control ui-field @error('duracion_min') is-invalid @enderror"
                                   value="{{ old('duracion_min', $leccion->duracion_min ?? '') }}" min="0">
                            @error('duracion_min') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label ui-label">Contenido de texto (Opcional)</label>
                            <textarea name="contenido"
                                      class="form-control ui-field @error('contenido') is-invalid @enderror"
                                      rows="3">{{ old('contenido', $leccion->contenido ?? '') }}</textarea>
                            @error('contenido') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <div class="form-check form-switch p-3 rounded-3 d-flex align-items-center"
                                 style="background:rgba(13, 43, 78, 0.06); color:#0d2b4e; border:1px solid rgba(13, 43, 78, 0.14);">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="es_preview" id="es_preview" value="1"
                                       {{ old('es_preview', $leccion->es_preview ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="es_preview">¿Es una lección de vista previa (Gratis)?</label>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="ui-modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 rounded-3 fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-ui-submit">
                        <i class="bi bi-save me-1"></i> {{ $esEdicion ? 'Actualizar' : 'Guardar' }} Lección
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__modalLeccionInit) return;
        window.__modalLeccionInit = true;

        document.addEventListener('show.bs.modal', function (event) {
            if (event.target.id !== 'modalCrearLeccion') return;

            const btn = event.relatedTarget;
            if (!btn || !btn.dataset.moduloId) return;

            const modal = event.target;
            modal.querySelector('form').reset();
            modal.querySelector('#modulo_id_input').value = btn.dataset.moduloId;
            modal.querySelector('#modulo_nombre').value = btn.dataset.moduloTitulo ?? '';
        });

        document.addEventListener('submit', function (e) {
            if (!e.target.closest('#modalCrearLeccion')) return;
            const input = document.getElementById('modulo_id_input');
            if (input && !input.value) {
                e.preventDefault();
                alert('Abre el formulario desde el botón "Nueva Lección" de un módulo.');
            }
        });
    })();
</script>