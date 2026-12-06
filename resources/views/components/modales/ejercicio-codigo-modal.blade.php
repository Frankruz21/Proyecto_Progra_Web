{{-- resources/views/components/modales/ejercicio-codigo-modal.blade.php --}}
@include('components.modales.modal-styles')

<div class="modal fade ui-curso-modal" id="modalEjercicioCodigo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="formEjercicioCodigo" method="POST" action="">
                @csrf

                <!-- Header -->
                <div class="ui-modal-header d-flex align-items-start justify-content-between position-relative">
                    <div class="position-relative" style="z-index: 1;">
                        <span class="ui-code-badge mb-2">
                            <span>&lt;/&gt;</span>
                            <span>EJERCICIO CÓDIGO</span>
                        </span>
                        <h5 class="modal-title fw-bold fs-5 mb-0 text-white" id="tituloModalEjercicioCodigo">
                            <i class="bi bi-code-slash me-2"></i>Enunciado de Código
                        </h5>
                        <small class="text-white-50 d-block mt-1" id="subtituloLeccionEjercicio"></small>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-relative" style="z-index: 1;" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4 bg-white">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label for="ejercicio_lenguaje" class="form-label ui-label">Lenguaje de programación</label>
                            <select name="lenguaje" id="ejercicio_lenguaje" class="form-select ui-field" required>
                                <option value="python">Python</option>
                                <option value="javascript">JavaScript</option>
                                <option value="php">PHP</option>
                                <option value="sql">SQL</option>
                                <option value="java">Java</option>
                                <option value="csharp">C#</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label for="ejercicio_enunciado" class="form-label ui-label">Enunciado del ejercicio</label>
                            <textarea name="enunciado" id="ejercicio_enunciado" rows="5"
                                      class="form-control ui-field"
                                      placeholder="Escribe las instrucciones y lo que debe resolver el estudiante..."
                                      required></textarea>
                        </div>

                        <div class="col-md-12">
                            <label for="ejercicio_codigo_inicial" class="form-label ui-label">Código inicial (Opcional)</label>
                            <textarea name="codigo_inicial" id="ejercicio_codigo_inicial" rows="4"
                                      class="form-control ui-field font-mono"
                                      spellcheck="false"
                                      placeholder="// Plantilla o código base opcional..."></textarea>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="ui-modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 rounded-3 fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-ui-submit">
                        <i class="bi bi-save me-1"></i> Guardar Enunciado
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__modalEjercicioCodigoInit) return;
        window.__modalEjercicioCodigoInit = true;

        const urlTemplate = @json(route('admin.ejercicios-codigo.store', ['leccion' => '__LECCION__']));

        document.addEventListener('show.bs.modal', function (event) {
            if (event.target.id !== 'modalEjercicioCodigo') return;

            const btn = event.relatedTarget;
            const form = document.getElementById('formEjercicioCodigo');
            const subtitulo = document.getElementById('subtituloLeccionEjercicio');
            const selectLang = document.getElementById('ejercicio_lenguaje');
            const textareaEnun = document.getElementById('ejercicio_enunciado');
            const textareaInit = document.getElementById('ejercicio_codigo_inicial');

            if (!btn || !form) return;

            const leccionId = btn.dataset.leccionId;
            const leccionTitulo = btn.dataset.leccionTitulo || '';
            const ejercicio = btn.dataset.ejercicio ? JSON.parse(btn.dataset.ejercicio) : null;

            form.action = urlTemplate.replace('__LECCION__', encodeURIComponent(leccionId));
            if (subtitulo) subtitulo.textContent = leccionTitulo ? `Lección: ${leccionTitulo}` : '';

            if (selectLang) selectLang.value = ejercicio?.lenguaje || 'python';
            if (textareaEnun) textareaEnun.value = ejercicio?.enunciado || '';
            if (textareaInit) textareaInit.value = ejercicio?.codigo_inicial || '';
        });
    })();
</script>
