@include('components.modales.modal-styles')

<div class="modal fade ui-curso-modal" id="modalCrearModulo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="formCrearModulo" action="{{ route('admin.modulos.store') }}" method="POST">
                @csrf

                <input type="hidden" name="curso_id" value="{{ $cursoId }}">

                <!-- Header -->
                <div class="ui-modal-header d-flex align-items-start justify-content-between position-relative">
                    <div class="position-relative" style="z-index: 1;">
                        <span class="ui-code-badge mb-2">
                            <span>&lt;/&gt;</span>
                            <span>NUEVO</span>
                        </span>
                        <h5 class="modal-title fw-bold fs-5 mb-0 text-white">Crear Nuevo Módulo</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-relative" style="z-index: 1;" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4 bg-white">
                    <div class="row g-3">

                        @if($cursoId)
                            <div class="col-md-12">
                                <div class="alert py-2 px-3 mb-0 small fw-medium"
                                     style="background: rgba(13, 43, 78, 0.06); color: #0d2b4e; border: 1px solid rgba(13, 43, 78, 0.14); border-radius: 12px;">
                                    <i class="bi bi-info-circle me-1"></i> El módulo se creará para el curso seleccionado.
                                </div>
                            </div>
                        @endif

                        <div class="col-md-12">
                            <label class="form-label ui-label">Título del Módulo</label>
                            <input type="text" name="titulo" class="form-control ui-field @error('titulo') is-invalid @enderror" value="{{ old('titulo') }}" required>
                            @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label ui-label">Descripción (Opcional)</label>
                            <textarea name="descripcion" class="form-control ui-field" rows="3">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label ui-label">Orden</label>
                            <input type="number" name="orden" class="form-control ui-field @error('orden') is-invalid @enderror" value="{{ old('orden', 1) }}" required min="1">
                            @error('orden') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="ui-modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 rounded-3 fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" id="btnSubmitCrearModulo" class="btn btn-ui-submit">
                        <i class="bi bi-save me-1"></i>
                        <span class="btn-text">Guardar Módulo</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__modalCrearModuloInit) return;
        window.__modalCrearModuloInit = true;

        const form = document.getElementById('formCrearModulo');
        const btnSubmit = document.getElementById('btnSubmitCrearModulo');

        function resetearBoton() {
            if (!btnSubmit) return;
            btnSubmit.disabled = false;
            btnSubmit.dataset.submitting = '0';
            const label = btnSubmit.querySelector('.btn-text');
            if (label) label.textContent = 'Guardar Módulo';
        }

        document.addEventListener('show.bs.modal', function (event) {
            if (event.target.id === 'modalCrearModulo') {
                resetearBoton();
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