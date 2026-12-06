{{-- resources/views/components/modales/create-recurso-modal.blade.php --}}
@include('components.modales.modal-styles')

@php
    $usuarioActual = auth()->user();
    $instructorActual = $usuarioActual?->instructor;
    $nombreInstructor = $usuarioActual?->name ?? $instructorActual?->nombre ?? 'Instructor no identificado';
    $instructorId = $instructorActual?->id ?? $usuarioActual?->id;
@endphp

<div class="modal fade ui-curso-modal" id="modalCrearRecurso" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="formCrearRecurso"
                  action="{{ route('admin.recursos.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <!-- Header -->
                <div class="ui-modal-header d-flex align-items-start justify-content-between position-relative">
                    <div class="position-relative" style="z-index: 1;">
                        <span class="ui-code-badge mb-2">
                            <span>&lt;/&gt;</span>
                            <span>NUEVO</span>
                        </span>
                        <h5 class="modal-title fw-bold fs-5 mb-0 text-white">
                            <i class="bi bi-paperclip me-2"></i>Subir Recurso
                        </h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-relative" style="z-index: 1;" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4 bg-white">
                    <div class="row g-3">

                        <!-- Instructor logueado (solo visual) -->
                        <div class="col-md-12">
                            <label class="form-label ui-label">Instructor</label>
                            <input type="text"
                                   value="{{ $nombreInstructor }}"
                                   class="form-control ui-field"
                                   style="background:#eef2f7; color:#475569;"
                                   disabled>
                            <input type="hidden" name="instructor_id" id="recurso_instructor_id" value="{{ $instructorId }}">
                        </div>

                        <!-- Lección asignada -->
                        <div class="col-md-12">
                            <label class="form-label ui-label">Lección asignada</label>
                            <input type="text" id="recurso_leccion_titulo"
                                   class="form-control ui-field"
                                   style="background:#eef2f7; color:#475569;"
                                   disabled>
                            <input type="hidden" name="leccion_id" id="recurso_leccion_id">
                        </div>

                        <!-- Título del recurso -->
                        <div class="col-md-12">
                            <label class="form-label ui-label">Título del Recurso</label>
                            <input type="text" name="titulo"
                                   class="form-control ui-field @error('titulo') is-invalid @enderror"
                                   value="{{ old('titulo') }}" >
                            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Tipo de recurso -->
                        <div class="col-md-12">
                            <label class="form-label ui-label">Tipo</label>
                            <select name="tipo"
                                    class="form-select ui-field @error('tipo') is-invalid @enderror" required>
                                <option value="guia" {{ old('tipo') == 'guia' ? 'selected' : '' }}>Guía</option>
                                <option value="silabario" {{ old('tipo') == 'silabario' ? 'selected' : '' }}>Silabario</option>
                                <option value="codigo_fuente" {{ old('tipo') == 'codigo_fuente' ? 'selected' : '' }}>Código Fuente</option>
                            </select>
                            @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Archivo -->
                        <div class="col-md-12">
                            <div class="ui-dropzone">
                                <i class="bi bi-cloud-arrow-up fs-4 d-block mb-1" style="color:#0d2b4e;"></i>
                                <span class="small text-secondary d-block mb-2">Arrastra un archivo aquí o selecciónalo</span>
                                <input type="file" name="archivo" class="form-control ui-field @error('archivo') is-invalid @enderror" required>
                                <div class="ui-dropzone-name"></div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="ui-modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 rounded-3 fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" id="btnSubmitRecurso" class="btn btn-ui-submit">
                        <i class="bi bi-cloud-arrow-up me-1"></i>
                        <span id="textoBtnRecurso">Subir</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__modalCrearRecursoAntiDobleClic) return;
        window.__modalCrearRecursoAntiDobleClic = true;

        const form = document.getElementById('formCrearRecurso');
        const btn = document.getElementById('btnSubmitRecurso');
        const textoBtn = document.getElementById('textoBtnRecurso');
        const modalEl = document.getElementById('modalCrearRecurso');

        if (!form || !btn) return;

        let enviando = false;

        function resetearBoton() {
            enviando = false;
            btn.disabled = false;
            if (textoBtn) textoBtn.textContent = 'Subir';
        }

        form.addEventListener('submit', function (e) {
            if (enviando) {
                e.preventDefault();
                return false;
            }

            if (!form.checkValidity()) {
                return;
            }

            enviando = true;
            btn.disabled = true;
            if (textoBtn) textoBtn.textContent = 'Subiendo...';
        });

        window.addEventListener('pageshow', resetearBoton);
        modalEl?.addEventListener('hidden.bs.modal', resetearBoton);
    })();
</script>