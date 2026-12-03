{{-- resources/views/components/modales/edit-leccion-modal.blade.php --}}
@include('components.modales.modal-styles')

<div class="modal fade ui-curso-modal" id="modalEditarLeccion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="formEditarLeccion" method="POST" action="">
                @csrf
                @method('PUT')

                <!-- Header -->
                <div class="ui-modal-header d-flex align-items-start justify-content-between position-relative">
                    <div class="position-relative" style="z-index: 1;">
                        <span class="ui-code-badge mb-2">
                            <span>&lt;/&gt;</span>
                            <span>EDITAR</span>
                        </span>
                        <h5 class="modal-title fw-bold fs-5 mb-0 text-white">
                            <i class="bi bi-pencil-square me-2"></i>Editar Lección
                        </h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-relative" style="z-index: 1;" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4 bg-white">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label ui-label">Módulo / Curso</label>
                            <input type="text" id="edit_leccion_modulo_nombre" class="form-control ui-field"
                                   style="background:#eef2f7; color:#475569;"
                                   readonly tabindex="-1" placeholder="Módulo de la lección">
                            <input type="hidden" name="modulo_id" id="edit_leccion_modulo_id" value="">
                        </div>

                        <div class="col-md-12">
                            <label for="edit_leccion_titulo" class="form-label ui-label">Título de la Lección</label>
                            <input type="text" name="titulo" id="edit_leccion_titulo" class="form-control ui-field" required>
                        </div>

                        <div class="col-md-6">
                            <label for="edit_leccion_tipo" class="form-label ui-label">Tipo de Lección</label>
                            <select name="tipo" id="edit_leccion_tipo" class="form-select ui-field" required>
                                @foreach(['video' => 'Video', 'lectura' => 'Lectura', 'examen' => 'Examen', 'taller' => 'Taller', 'codigo' => 'Código'] as $valor => $texto)
                                    <option value="{{ $valor }}">{{ $texto }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="edit_leccion_orden" class="form-label ui-label">Orden</label>
                            <input type="number" name="orden" id="edit_leccion_orden" class="form-control ui-field" required min="1">
                        </div>

                        <div class="col-md-8">
                            <label for="edit_leccion_url" class="form-label ui-label">URL del contenido (Opcional)</label>
                            <input type="url" name="url_contenido" id="edit_leccion_url" class="form-control ui-field">
                        </div>

                        <div class="col-md-4">
                            <label for="edit_leccion_duracion" class="form-label ui-label">Duración (min)</label>
                            <input type="number" name="duracion_min" id="edit_leccion_duracion" class="form-control ui-field" min="0">
                        </div>

                        <div class="col-md-12">
                            <label for="edit_leccion_contenido" class="form-label ui-label">Contenido de texto (Opcional)</label>
                            <textarea name="contenido" id="edit_leccion_contenido" class="form-control ui-field" rows="3"></textarea>
                        </div>

                        <div class="col-md-12">
                            <div class="form-check form-switch p-3 rounded-3 d-flex align-items-center"
                                 style="background:rgba(13, 43, 78, 0.06); color:#0d2b4e; border:1px solid rgba(13, 43, 78, 0.14);">
                                <input type="hidden" name="es_preview" value="0">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="es_preview" id="edit_leccion_preview" value="1">
                                <label class="form-check-label fw-semibold" for="edit_leccion_preview">¿Es una lección de vista previa (Gratis)?</label>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="ui-modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 rounded-3 fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" id="btnSubmitEditarLeccion" class="btn btn-ui-submit">
                        <i class="bi bi-save me-1"></i>
                        <span class="btn-text">Actualizar Lección</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__modalEditarLeccionInit) return;
        window.__modalEditarLeccionInit = true;

        const modalEl = document.getElementById('modalEditarLeccion');
        const formEl = document.getElementById('formEditarLeccion');
        const btnSubmit = document.getElementById('btnSubmitEditarLeccion');
        const baseUrl = "{{ url('/admin/lecciones') }}";

        function resetearBoton() {
            if (!btnSubmit) return;
            btnSubmit.disabled = false;
            btnSubmit.dataset.submitting = '0';
            const label = btnSubmit.querySelector('.btn-text');
            if (label) label.textContent = 'Actualizar Lección';
        }

        function llenarFormulario(data, trigger) {
            if (!formEl || !data) return;

            const id = data.id ?? trigger?.dataset?.leccionId ?? '';
            formEl.action = data.url || `${baseUrl}/${id}`;

            document.getElementById('edit_leccion_modulo_id').value = data.modulo_id ?? '';
            document.getElementById('edit_leccion_modulo_nombre').value = data.modulo_titulo ?? data.modulo_nombre ?? '';
            document.getElementById('edit_leccion_titulo').value = data.titulo ?? '';
            document.getElementById('edit_leccion_tipo').value = data.tipo ?? 'video';
            document.getElementById('edit_leccion_orden').value = data.orden ?? 1;
            document.getElementById('edit_leccion_url').value = data.url_contenido ?? '';
            document.getElementById('edit_leccion_duracion').value = data.duracion_min ?? '';
            document.getElementById('edit_leccion_contenido').value = data.contenido ?? '';
            document.getElementById('edit_leccion_preview').checked = Boolean(Number(data.es_preview));
        }

        document.addEventListener('show.bs.modal', function (event) {
            if (event.target.id !== 'modalEditarLeccion') return;
            resetearBoton();

            const trigger = event.relatedTarget;
            if (!trigger) return;

            let raw = trigger.getAttribute('data-leccion');
            if (!raw && window.__leccionesEditMap && trigger.dataset.leccionId) {
                llenarFormulario(window.__leccionesEditMap[trigger.dataset.leccionId], trigger);
                return;
            }

            if (raw) {
                try {
                    llenarFormulario(JSON.parse(raw), trigger);
                } catch (_) {}
            }
        });

        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-bs-target="#modalEditarLeccion"], [data-editar-leccion]');
            if (!trigger) return;

            resetearBoton();

            let raw = trigger.getAttribute('data-leccion') || trigger.getAttribute('data-editar-leccion');
            if (raw) {
                try {
                    llenarFormulario(JSON.parse(raw), trigger);
                } catch (_) {}
            }

            if (!trigger.hasAttribute('data-bs-toggle') && modalEl) {
                e.preventDefault();
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });

        if (formEl && btnSubmit) {
            formEl.addEventListener('submit', function (e) {
                if (btnSubmit.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }

                if (!formEl.checkValidity()) {
                    return;
                }

                btnSubmit.dataset.submitting = '1';
                btnSubmit.disabled = true;
                const label = btnSubmit.querySelector('.btn-text');
                if (label) label.textContent = 'Guardando…';
            });
        }
    })();
</script>