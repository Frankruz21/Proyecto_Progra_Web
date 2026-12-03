{{-- resources/views/components/modales/edit-modulo-modal.blade.php --}}
@include('components.modales.modal-styles')

<div class="modal fade ui-curso-modal" id="modalEditarModulo" tabindex="-1" aria-labelledby="modalEditarModuloLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="formEditarModulo" method="POST" action="">
                @csrf
                @method('PUT')

                <!-- Header -->
                <div class="ui-modal-header d-flex align-items-start justify-content-between position-relative">
                    <div class="position-relative" style="z-index: 1;">
                        <span class="ui-code-badge mb-2">
                            <span>&lt;/&gt;</span>
                            <span>EDITAR</span>
                        </span>
                        <h5 class="modal-title fw-bold fs-5 mb-0 text-white" id="modalEditarModuloLabel">
                            <i class="bi bi-pencil-square me-2"></i>Editar Módulo
                        </h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-relative" style="z-index: 1;" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4 bg-white">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label for="edit_modulo_curso_id" class="form-label ui-label">Curso</label>
                            <select name="curso_id" id="edit_modulo_curso_id" class="form-select ui-field" required>
                                @foreach($cursos ?? [] as $curso)
                                    <option value="{{ $curso->id }}">{{ $curso->titulo }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label for="edit_modulo_titulo" class="form-label ui-label">Título del Módulo</label>
                            <input type="text" name="titulo" id="edit_modulo_titulo" class="form-control ui-field" required>
                        </div>

                        <div class="col-md-4">
                            <label for="edit_modulo_orden" class="form-label ui-label">Orden</label>
                            <input type="number" name="orden" id="edit_modulo_orden" min="1" class="form-control ui-field" required>
                        </div>

                        <div class="col-md-12">
                            <label for="edit_modulo_descripcion" class="form-label ui-label">Descripción (Opcional)</label>
                            <textarea name="descripcion" id="edit_modulo_descripcion" rows="3" class="form-control ui-field"></textarea>
                        </div>

                        <div class="col-md-12">
                            <div class="form-check form-switch p-3 rounded-3 d-flex align-items-center"
                                 style="background:rgba(13, 43, 78, 0.06); color:#0d2b4e; border:1px solid rgba(13, 43, 78, 0.14);">
                                <input type="hidden" name="activo" value="0">
                                <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" name="activo" id="edit_modulo_activo" value="1">
                                <label class="form-check-label fw-semibold" for="edit_modulo_activo">¿Módulo activo y visible en el curso?</label>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="ui-modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 rounded-3 fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" id="btnSubmitEditarModulo" class="btn btn-ui-submit">
                        <i class="bi bi-save me-1"></i>
                        <span class="btn-text">Actualizar Módulo</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__modalEditarModuloInit) return;
        window.__modalEditarModuloInit = true;

        const form = document.getElementById('formEditarModulo');
        const btnSubmit = document.getElementById('btnSubmitEditarModulo');

        function resetearBotonSubmit() {
            if (!btnSubmit) return;
            btnSubmit.disabled = false;
            btnSubmit.dataset.submitting = '0';
            const label = btnSubmit.querySelector('.btn-text');
            if (label) label.textContent = 'Actualizar Módulo';
        }

        document.addEventListener('show.bs.modal', function (event) {
            if (event.target.id === 'modalEditarModulo') {
                resetearBotonSubmit();
            }
        });

        if (form && btnSubmit) {
            form.addEventListener('submit', function (e) {
                if (btnSubmit.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }

                if (!form.checkValidity()) {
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